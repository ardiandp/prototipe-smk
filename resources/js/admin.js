import DataTable from 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.css';

document.querySelectorAll('table.table').forEach((table) => {
    const emptyState = table.querySelector('tbody td[colspan]');
    const emptyMessage = emptyState?.textContent?.trim();

    if (emptyState) {
        table.querySelector('tbody')?.replaceChildren();
    }

    new DataTable(table, {
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        language: {
            emptyTable: emptyMessage || 'Tidak ada data tersedia.',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
            infoFiltered: '(difilter dari _MAX_ total data)',
            lengthMenu: 'Tampilkan _MENU_ data',
            search: 'Cari:',
            zeroRecords: 'Data yang cocok tidak ditemukan',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya',
            },
        },
    });
});
