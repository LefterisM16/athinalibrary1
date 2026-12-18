'use strict';
const mapElement = document.getElementById('map');
if (mapElement) {
  if (typeof L !== 'undefined') {
    const map = L.map(mapElement).setView([37.994014,23.721463],16);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap contributors'}).addTo(map);
    L.marker([37.994014,23.721463]).addTo(map).bindPopup('Δημοτική Βιβλιοθήκη Αθηνών');
  } else document.getElementById('map-note').hidden=false;
}
document.querySelectorAll('form[data-validation]').forEach(form => {
  form.addEventListener('input', () => { for (const input of form.elements) if(input.setCustomValidity) input.setCustomValidity(''); });
  form.addEventListener('submit', event => {
    const password=form.elements.password;
    if(form.dataset.validation==='register') {
      const size=new TextEncoder().encode(password.value).length;
      if(size<8 || size>72) password.setCustomValidity('Ο κωδικός πρέπει να έχει μήκος 8–72 byte.');
      if(!form.elements.username.value.trim()) form.elements.username.setCustomValidity('Συμπληρώστε όνομα χρήστη.');
    }
    if(!form.checkValidity()){event.preventDefault();form.reportValidity();}
  });
});
