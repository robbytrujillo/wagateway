const express = require("express");
const http = require("http");
const socketIo = require("socket.io");
const cors = require("cors");
const qrcode = require("qrcode");

const { Client, LocalAuth, MessageMedia } = require("whatsapp-web.js");

const app = express();

const server = http.createServer(app);

const io = socketIo(server, {
  cors: {
    origin: "*",
  },
});

app.use(cors());
app.use(express.json());

const clients = {};

function createSession(sessionId) {
  const client = new Client({
    authStrategy: new LocalAuth({
      clientId: sessionId,
    }),

    puppeteer: {
      headless: true,
      args: ["--no-sandbox"],
    },
  });

  client.on("qr", async (qr) => {
    const qrImage = await qrcode.toDataURL(qr);

    io.emit("qr-" + sessionId, qrImage);

    console.log(sessionId + " QR");
  });

  client.on("ready", () => {
    io.emit("ready-" + sessionId, "WhatsApp Connected");

    console.log(sessionId + " READY");
  });

  client.on("message", async (message) => {
    const text = message.body.toLowerCase();

    if (text.includes("harga")) {
      await message.reply("Silakan cek katalog kami");
    }

    if (text.includes("promo")) {
      await message.reply("Promo terbaru tersedia");
    }
  });

  client.initialize();

  clients[sessionId] = client;
}

createSession("device1");
createSession("device2");
createSession("device3");

app.post("/send-message", async (req, res) => {
  try {
    const { sessionId, number, message } = req.body;

    const client = clients[sessionId];

    await client.sendMessage(number + "@c.us", message);

    res.json({
      success: true,
      message: "Message sent",
    });
  } catch (err) {
    res.json({
      success: false,
      error: err.message,
    });
  }
});

app.post("/broadcast", async (req, res) => {
  try {
    const { sessionId, numbers, message } = req.body;

    const client = clients[sessionId];

    for (const number of numbers) {
      await client.sendMessage(number + "@c.us", message);

      console.log("Send:", number);

      const delay = Math.floor(Math.random() * 5000) + 3000;

      await new Promise((resolve) => setTimeout(resolve, delay));
    }

    res.json({
      success: true,
    });
  } catch (err) {
    res.json({
      success: false,
      error: err.message,
    });
  }
});

app.post("/send-image", async (req, res) => {
  try {
    const { sessionId, number, image, caption } = req.body;

    const client = clients[sessionId];

    const media = MessageMedia.fromFilePath(image);

    await client.sendMessage(number + "@c.us", media, {
      caption: caption,
    });

    res.json({
      success: true,
    });
  } catch (err) {
    res.json({
      success: false,
      error: err.message,
    });
  }
});

server.listen(3000, () => {
  console.log("Server Running Port 3000");
});
