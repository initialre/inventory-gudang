

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

$(document).ready(function() {
    // Hide results when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#barang_search, #barang_results').length) {
            $('#barang_results').addClass('hidden');
        }
    });


    const searchInput = document.getElementById('barang_search');
    const resultsDiv = document.getElementById('barang_results');
    const hiddenId = document.getElementById('barang_id');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value;
            if (query.length < 2) {
                resultsDiv.classList.add('hidden');
                return;
            }
            
            fetch(`/api/barang/search?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    resultsDiv.innerHTML = '';
                    data.forEach(barang => {
                        const div = document.createElement('div');
                        div.className = 'p-2 hover:bg-gray-100 cursor-pointer border-b';
                        div.innerHTML = `<strong>${barang.name}</strong> (${barang.unit}) - Stock: ${barang.current_stock}`;
                        div.onclick = () => {
                            searchInput.value = barang.name;
                            hiddenId.value = barang.id;
                            resultsDiv.classList.add('hidden');
                        };
                        resultsDiv.appendChild(div);
                    });
                    resultsDiv.classList.remove('hidden');
                });
        });
    }
});
</script>

