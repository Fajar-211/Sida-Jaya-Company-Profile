const tombol = document.getElementById('tombol_add');
const box = document.getElementById('add');
tombol.addEventListener('click', function(){
    box.classList.toggle('hidden');
});