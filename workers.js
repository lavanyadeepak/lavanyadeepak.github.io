const ALLOWED_ORIGINS = new Set([
  "https://rf.gd",
  "https://www.rf.gd",
  "https://lavanyadeepak.github.io",
  "http://localhost:8088",
  "http://127.0.0.1:8088",
]);
const MAX_ATTACHMENTS = 5;
const MAX_ATTACHMENT_BYTES = 10 * 1024 * 1024;
const MAX_TOTAL_ATTACHMENT_BYTES = 20 * 1024 * 1024;

export default {
  async fetch(request, env) {
    const requestOrigin = request.headers.get("Origin") || "";
    const allowedOrigin = ALLOWED_ORIGINS.has(requestOrigin) ? requestOrigin : "https://lavanyadeepak.github.io";
    const corsHeaders = {
      "Access-Control-Allow-Origin": allowedOrigin,
      "Access-Control-Allow-Methods": "POST, OPTIONS",
      "Access-Control-Allow-Headers": "Content-Type",
    };

    if (request.method === "OPTIONS") {
      return new Response(null, { headers: corsHeaders });
    }

    if (request.method !== "POST") {
      return jsonResponse({ status: "error", message: "Method not allowed" }, 405, corsHeaders);
    }

    try {
      let data;
      let attachments;
      const contentType = request.headers.get("Content-Type") || "";
      if (contentType.includes("multipart/form-data")) {
        const form = await request.formData();
        data = JSON.parse(String(form.get("payload") || "{}"));
        attachments = normaliseAttachments([...form.entries()]
          .filter(([name, value]) => name === "media" && value instanceof Blob)
          .map(([, value]) => ({ name: value.name, blob: value })));
      } else {
        data = await request.json();
        attachments = normaliseAttachments(data.attachments);
      }

      // Silently drop bot submissions that fill the hidden honeypot field.
      if (data.website) {
        return jsonResponse({ status: "ok", ok: true }, 200, corsHeaders);
      }

      if (!data.turnstileToken) {
        return jsonResponse({ status: "error", message: "Missing CAPTCHA token" }, 400, corsHeaders);
      }
      if (!env.TURNSTILE_SECRET_KEY) {
        throw new Error("TURNSTILE_SECRET_KEY is not configured");
      }

      const verifyBody = new URLSearchParams({
        secret: env.TURNSTILE_SECRET_KEY,
        response: String(data.turnstileToken),
      });
      const remoteIp = request.headers.get("CF-Connecting-IP");
      if (remoteIp) verifyBody.set("remoteip", remoteIp);

      const verifyRes = await fetch("https://challenges.cloudflare.com/turnstile/v0/siteverify", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: verifyBody,
      });
      const verifyData = await verifyRes.json();
      if (!verifyRes.ok || !verifyData.success) {
        return jsonResponse({ status: "error", message: "CAPTCHA verification failed" }, 403, corsHeaders);
      }

      attachments = attachments || [];
      const text = buildTelegramHtml(data);
      const channelId = env.CHANNEL_ID || "@petcarevolunteer";

      await telegramRequest(env, "sendMessage", {
        chat_id: channelId,
        text,
        parse_mode: "HTML",
        disable_web_page_preview: false,
      });

      for (let index = 0; index < attachments.length; index += 1) {
        await sendAttachment(env, channelId, attachments[index], index);
      }

      return jsonResponse({ status: "ok", ok: true }, 200, corsHeaders);
    } catch (error) {
      return jsonResponse({ status: "error", message: error instanceof Error ? error.message : "Unexpected error" }, 500, corsHeaders);
    }
  },
};

function jsonResponse(body, status, corsHeaders) {
  return new Response(JSON.stringify(body), {
    status,
    headers: { ...corsHeaders, "Content-Type": "application/json; charset=utf-8" },
  });
}

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

function safeMapUrl(value) {
  try {
    const url = new URL(String(value || ""));
    if (url.protocol !== "https:" || url.hostname !== "www.google.com") return "";
    if (url.pathname !== "/maps/search/") return "";
    return url.toString();
  } catch {
    return "";
  }
}

function safePhoneUrl(value) {
  const phone = String(value || "").replace(/[^0-9+]/g, "");
  return /^\+?[0-9]{7,15}$/.test(phone) ? `tel:${phone}` : "";
}

function safeEmailUrl(value) {
  const email = String(value || "").trim();
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) ? `mailto:${encodeURIComponent(email)}` : "";
}

function cleanTag(value) {
  return String(value || "").replace(/^#+/, "").replace(/[^a-zA-Z0-9_-]/g, "").slice(0, 40);
}

function getTags(data) {
  const tags = Array.isArray(data.tags) ? data.tags : [];
  return [...new Set(tags.map(cleanTag).filter(Boolean))].slice(0, 30);
}

function buildTelegramHtml(data) {
  const tags = getTags(data);
  const urgencyTag = cleanTag(data.urgency);
  const areaTag = cleanTag(data.detectedArea);
  if (urgencyTag && !tags.includes(urgencyTag)) tags.unshift(urgencyTag);
  if (areaTag && !tags.includes(areaTag)) tags.push(areaTag);

  const mapUrl = safeMapUrl(data.mapUrl);
  const mapLink = mapUrl ? ` <a href="${escapeHtml(mapUrl)}">📍 Open Google Maps</a>` : "";
  const phone = escapeHtml(data.phone);
  const email = escapeHtml(data.email);

  return [
    "🚨 <b>NEW RESCUE ALERT</b>",
    `<b>Region:</b> ${escapeHtml(data.region || "General")}`,
    `<b>Tags:</b> ${tags.length ? tags.map((tag) => `#${escapeHtml(tag)}`).join(" ") : "None"}`,
    `<b>Location:</b> ${escapeHtml(data.location || "Not provided")}${mapLink}`,
    data.latitude && data.longitude ? `<b>Coordinates:</b> ${escapeHtml(data.latitude)}, ${escapeHtml(data.longitude)}` : "",
    `<b>Request note:</b> ${escapeHtml(data.description || "Not provided")}`,
    `<b>Name:</b> ${escapeHtml(data.name || "Not provided")}`,
    `<b>Phone:</b> ${phone || "Not provided"}`,
    email ? `<b>Email:</b> ${email}` : "",
  ].filter(Boolean).join("\n");
}

function normaliseAttachments(items) {
  if (!Array.isArray(items)) return [];
  if (items.length > MAX_ATTACHMENTS) throw new Error(`Maximum ${MAX_ATTACHMENTS} attachments allowed`);
  let totalBytes = 0;
  return items.map((item, index) => {
    const blob = item && item.blob instanceof Blob ? item.blob : attachmentToBlob(item);
    if (!blob || blob.size === 0) throw new Error(`Invalid attachment ${index + 1}`);
    if (blob.size > MAX_ATTACHMENT_BYTES) throw new Error(`Attachment ${index + 1} exceeds 10 MB`);
    totalBytes += blob.size;
    if (totalBytes > MAX_TOTAL_ATTACHMENT_BYTES) throw new Error("Total attachments exceed 20 MB");
    return { item, blob };
  });
}

async function sendAttachment(env, channelId, attachment, index) {
  const { item, blob } = attachment;
  const mime = blob.type || "";
  let endpoint = "sendDocument";
  let fieldName = "document";
  if (mime.startsWith("image/")) { endpoint = "sendPhoto"; fieldName = "photo"; }
  else if (mime.startsWith("video/")) { endpoint = "sendVideo"; fieldName = "video"; }
  else if (mime.startsWith("audio/")) { endpoint = "sendAudio"; fieldName = "audio"; }

  const form = new FormData();
  form.append("chat_id", channelId);
  form.append(fieldName, blob, String(item.name || `attachment_${index + 1}`));
  if (endpoint === "sendVideo") form.append("supports_streaming", "true");
  await telegramRequest(env, endpoint, form);
}

async function telegramRequest(env, endpoint, body) {
  if (!env.BOT_TOKEN) throw new Error("BOT_TOKEN is not configured");
  const response = await fetch(`https://api.telegram.org/bot${env.BOT_TOKEN}/${endpoint}`, {
    method: "POST",
    headers: body instanceof FormData ? undefined : { "Content-Type": "application/json" },
    body: body instanceof FormData ? body : JSON.stringify(body),
  });
  const result = await response.json();
  if (!response.ok || !result.ok) throw new Error(result.description || `Telegram ${endpoint} failed`);
  return result;
}

function attachmentToBlob(item) {
  if (!item) return null;
  const raw = item.base64 || item.data || item.content || item.dataUrl || "";
  if (!raw || typeof raw !== "string") return null;
  let mimeType = item.type || item.mimeType || "application/octet-stream";
  let base64 = raw;
  if (raw.startsWith("data:")) {
    const commaIndex = raw.indexOf(",");
    if (commaIndex < 0) return null;
    const header = raw.slice(5, commaIndex);
    mimeType = header.split(";")[0] || mimeType;
    base64 = raw.slice(commaIndex + 1);
  }
  if (!/^[A-Za-z0-9+/]*={0,2}$/.test(base64)) return null;
  const binary = atob(base64);
  const bytes = new Uint8Array(binary.length);
  for (let index = 0; index < binary.length; index += 1) bytes[index] = binary.charCodeAt(index);
  return new Blob([bytes], { type: mimeType });
}
