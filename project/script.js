function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  if (!input || !table) return;
  const q = input.value.trim().toLowerCase();
  table.querySelectorAll('tbody tr').forEach((row) => {
    row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
  });
}

function closeEditModal() {
  const modal = document.getElementById('edit-modal');
  const overlay = document.getElementById('modal-overlay');
  if (modal) modal.classList.remove('active');
  if (overlay) overlay.classList.remove('active');
}