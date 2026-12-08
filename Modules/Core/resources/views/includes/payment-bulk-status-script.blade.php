<script>
  $(function () {
    const rowCheckbox = '.payment-change-status-checkbox';
    const selectAll = '#select-all-payments';
    const operations = '#operation-buttons-row';

    function syncSelection() {
      const rows = $(rowCheckbox);
      const selectedCount = rows.filter(':checked').length;
      const hasSelection = selectedCount > 0;

      $(operations).toggleClass('d-none', !hasSelection).toggleClass('d-flex', hasSelection);
      $(selectAll).prop('checked', hasSelection && selectedCount === rows.length);
    }

    $(document).on('change', selectAll, function () {
      $(rowCheckbox).prop('checked', this.checked);
      syncSelection();
    });

    $(document).on('change', rowCheckbox, syncSelection);

    $(document).on('click', operations + ' button', function () {
      const selected = $(rowCheckbox).filter(':checked');
      if (!selected.length) {
        return;
      }

      const form = $(operations).find('form');
      $(this).prop('disabled', true);
      selected.each(function () {
        $('<input>', { type: 'hidden', name: 'ids[]', value: this.value }).appendTo(form);
      });
      form.trigger('submit');
    });

    syncSelection();
  });
</script>
