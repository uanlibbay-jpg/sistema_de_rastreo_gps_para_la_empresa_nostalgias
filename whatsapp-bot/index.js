// index.js
const venom = require('venom-bot');
const express = require('express');
const cors = require('cors');

const PORT = process.env.PORT || 3000;
const API_KEY = process.env.API_KEY || 'mi-token-supersecreto'; // cámbialo

const app = express();
app.use(express.json());
app.use(cors());

let clientVenom;

// Inicializa sesión (se guarda en .wwebjs_auth/**, no tendrás que escanear siempre)
venom
  .create({
    session: 'gps-nostalgias',
    multidevice: true,
    headless: true,              // en Windows funciona ok en headless
    logQR: true,                 // muestra el QR en consola
    browserArgs: ['--no-sandbox','--disable-setuid-sandbox'],
  })
  .then((client) => {
    clientVenom = client;
    console.log('✅ Venom iniciado. Escanea el QR que aparece en la terminal (solo la 1ra vez).');
  })
  .catch((err) => {
    console.error('❌ Error al iniciar Venom:', err);
  });

// Middleware simple de auth por token
app.use((req, res, next) => {
  const token = req.headers['x-api-key'];
  if (!token || token !== API_KEY) return res.status(401).json({ error: 'Unauthorized' });
  next();
});

// Healthcheck
app.get('/health', (_req, res) => {
  res.json({ status: 'ok', venom_ready: !!clientVenom });
});

// Enviar mensaje
app.post('/send', async (req, res) => {
  try {
    if (!clientVenom) return res.status(503).json({ error: 'Venom no está listo aún' });

    const { telefono, mensaje } = req.body;
    if (!telefono || !mensaje) return res.status(400).json({ error: 'telefono y mensaje son requeridos' });

    // Formato E.164: Bolivia = 591 + 8 dígitos (ej: 5917xxxxxxx)
    const jid = `${telefono}@c.us`;
    await clientVenom.sendText(jid, mensaje);

    res.json({ status: 'ok', enviado: true });
  } catch (e) {
    console.error('❌ Error /send:', e);
    res.status(500).json({ error: 'No se pudo enviar el mensaje' });
  }
});

app.listen(PORT, () => {
  console.log(`🚀 API WhatsApp corriendo en http://localhost:${PORT}`);
  console.log(`🔑 Recuerda usar X-API-KEY: ${API_KEY}`);
});
