const express = require('express');
const path = require('path');

const app = express();

// static files (public)
app.use(express.static(path.join(__dirname, 'public')));

// fallback — index.html for SPA-ish behavior (not strictly needed)
app.get('*', (req, res) => {
    res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

const port = process.env.PORT || 3000;
app.listen(port, () => {
    console.log(`Client server listening at http://localhost:${port}`);
});
