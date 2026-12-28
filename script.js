function read() { try { return localStorage.getItem('homoName'); } catch { return null; } }

const name = read();
if (name) {
  const box = document.getElementById('account');
  box.textContent = 'Welcome, ' + name + ' ';
  const out = document.createElement('button');
  out.className = 'btn';
  out.style.width = 'auto';
  out.textContent = 'Logout';
  out.onclick = () => { localStorage.removeItem('homoName'); location.reload(); };
  box.append(out);
}

const form = document.getElementById('loginForm');
if (form) form.onsubmit = event => {
  event.preventDefault();
  try { localStorage.setItem('homoName', document.getElementById('name').value.trim()); } catch {}
  location.href = 'index.html';
};

const gallery = document.getElementById('gallery');
if (gallery) {
  const names = { classic: 'Classic', luxury: 'Luxury', wellness: 'Wellness communities', commercial: 'Commercial' };
  let c = new URLSearchParams(location.search).get('c');
  if (!Object.hasOwn(names, c)) c = 'classic';
  document.getElementById('galleryTitle').textContent = names[c];
  const files = c === 'classic' ? [1, 2, 3, 4, 5, 6, 7].map(i => 'room' + i) : [c];
  for (const f of files) {
    const img = document.createElement('img');
    img.className = c === 'classic' ? 'room' : 'cover';
    img.src = 'images/' + f + '.jpg';
    img.alt = names[c] + ' property';
    gallery.append(img);
  }
}
