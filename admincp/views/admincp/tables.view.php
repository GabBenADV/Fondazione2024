<script type="text/javascript" src="js/datatables-1.10/datatables.min.js"></script>
<script type="text/javascript" src="js/datatables-1.10/datatables.bootstrap4.min.js"></script>
<script type="text/javascript" src="js/datatables-1.10/Responsive-2.2.1/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" src="js/datatables-1.10/Responsive-2.2.1/js/responsive.bootstrap4.min.js"></script>
<script type="text/javascript" src="js/datatables-1.10/Moment/moment.min.js"></script>
<script type="text/javascript" src="js/datatables-1.10/Moment/datetime-moment.js"></script>
<link rel="stylesheet" href="js/datatables-1.10/RowReorder-1.2.3/css/rowReorder.bootstrap4.min.css">
</link>
<script type="text/javascript" src="js/datatables-1.10/RowReorder-1.2.3/js/dataTables.rowReorder.min.js"></script>

<?php

/**
 * Crea lo script per le datatable
 *
 * @param table: tabella da ordinare
 * @param sorting: riga da ordinare sempre
 * @param disableord: array di indici di colonne non ordinabili
 * @param perpage: seleziona uno specifico numero di occorrenze per pagina
 * @param columnFilter: Crea un filtro per le colonne
 * @param reorderFunc: Funzione di riordino
 * @param name: Nome tabella
 */
function getDataTableScript($table, $sorting = null, $disableord = null, $perpage = null, $columnFilter = false, $reorderFunc = false, $name = "table")
{
    global $core;

    $perpage = is_null($perpage) ? $core->perpage : $perpage;
    //Inizializzo la stringa per l'ordinamento
    $sortOut = array();
    if (!is_null($sorting)) {
        foreach (explode(',', $sorting) as $data) {
            list($row, $type) = explode(':', $data);
            $sortOut[] = "[{$row}, '{$type}']";
        }
    }
?>
    <script>
        <?php if ($columnFilter) { ?>
            $('#<?= $table ?> thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo('#<?= $table ?> thead');
        <?php } ?>

        $.fn.dataTable.moment('DD/MM/YYYY');
        const orderList = [<?= implode(",", $sortOut) ?>];
        const diabledOrderList = [<?= !is_null($disableord) ? implode(",", $disableord) : "" ?>];

        var <?= $table ?> = $('#<?= $table ?>').DataTable({
            oLanguage: {
                sUrl: "js/datatables-1.10/i18n/it.txt"
            },
            pagingType: "full_numbers",
            <?php if (!is_null($sorting)) { ?>
                order: orderList,
            <?php } else { ?>
                ordering: false,
            <?php } ?>
            pageLength: <?= $perpage ?>,
            lengthMenu: [<?= $perpage ?>, 10, 25, 50, 75, 100],
            responsive: true,
            autoWidth: true,
            stateSave: true,
            deferRender: true,
            dom: 'Bfrtip',
            buttons: [
                'csv', 'excel'
            ],
            <?php if ($reorderFunc) { ?>
                rowReorder: {
                    selector: 'td:not(:last-child)',
                    update: false
                    //dataSrc: 'listing_order',
                },
            <?php } ?>
            <?php
            if (!is_null($disableord)) {
                echo 'columnDefs: [ { "targets":[' . implode(",", $disableord) . '], "orderable": false} ],';
            }
            ?>
            <?php if ($columnFilter) { ?>
                orderCellsTop: true,
                fixedHeader: true,
                initComplete: function() {
                    var api = this.api();
                    api
                        .columns()
                        .eq(0)
                        .each(function(colIdx) {
                            var cell = $('.filters th').eq(
                                $(api.column(colIdx).header()).index()
                            );
                            if (!diabledOrderList.includes(colIdx)) {
                                var title = $(cell).text();
                                let valueCheck = localStorage.getItem(`<?= $name ?>_${colIdx}`)
                                $(cell).html(`<input type="text" placeholder="${title.trim()}" ${valueCheck === null ? "" : `value="${valueCheck}"`} />`);

                                if (valueCheck !== null) {
                                    setTimeout(function() {
                                        table
                                            .column(colIdx + ':visible')
                                            .search(valueCheck)
                                            .draw();
                                    }, 100)
                                }

                                $('input', $('.filters th').eq($(api.column(colIdx).header()).index()))
                                    .off('keyup change')
                                    .on('keyup change', function(e) {
                                        e.stopPropagation();

                                        $(this).attr('title', $(this).val());
                                        var regexr = '({search})';

                                        var cursorPosition = this.selectionStart;

                                        localStorage.setItem(`<?= $name ?>_${$(this).parent().index()}`, this.value)

                                        api.column(colIdx)
                                            .search(
                                                this.value != '' ?
                                                regexr.replace('{search}', '(((' + this.value + ')))') :
                                                '',
                                                this.value != '',
                                                this.value == ''
                                            )
                                            .draw();

                                        $(this)
                                            .focus()[0]
                                            .setSelectionRange(cursorPosition, cursorPosition);
                                    });
                            } else {
                                $(cell).html('');
                            }
                        });
                },
            <?php } ?>
        });

        <?php if ($reorderFunc) {
            // !! Richiede una funzione con 3 parametri: e, diff, edit
        ?>
            <?= $table ?>.on('row-reorder', <?= $reorderFunc ?>)
        <?php } ?>

        function deleteRow(table, id) {

            var api = $('#' + table).DataTable();
            var row = api.row(id);
            $(id).fadeOut(500, function() {
                row.remove();
                api.draw();
            });

        }

        $(document).ready(function() {
            $('#<?= $table ?>').css('width', '100%');
        });
    </script>
<?php
}

function createAction($type = 'internal', $action = null, $params = null, $icon = null, $tooltip = null, $furtherClasses = null, $do = null)
{

    global $admincp;

    switch ($type) {
        case 'internal':
            $link = ADMINURL . 'index.php?do=' . $admincp->do;
            if (isset($_GET['module'])) {
                $link .= "&module={$_GET['module']}";
            }
            break;
        case 'external':
            $link = ADMINURL . "index.php?do={$do}";
            break;

        case 'link':
            $link = $action;
            break;

        case 'js':
            $link = 'javascript:void(0);';
            $class = $action;
            $class = !is_null($furtherClasses) ? $class . ' ' . $furtherClasses : $class;
            break;

        case 'modal':
            $link = '#';
            $class = $action;
            break;

        default:
            break;
    }

    if ($type == 'internal' || $type == 'external') {
        if (!is_null($action)) {
            $link .= '&action=' . $action;
        }
        if (!is_null($params)) {
            if (is_array($params)) {
                foreach ($params as $key => $value) {
                    $link .= "&{$key}={$value}";
                }
            } else
                $link .= '&id=' . $params;
        }
        $class = !is_null($furtherClasses) ? $class . ' ' . $furtherClasses : null;
    }
?>
    <a href="<?= $link ?>" <?= !is_null($class) ? "class='{$class}'" : '' ?> data-id='<?= $params ?>' <?= !is_null($tooltip) ? "data-toggle='tooltip' title='{$tooltip}'" : '' ?>  style="text-decoration:none">
        <img class="table-icon" src='<?= ADMINURL ?>images/icons/actions/<?= $icon ?>.png' />
    </a>
    <?php
}

function getCheckIcon($flag, $alsoNo = false)
{
    if ($flag) {
    ?>
        <img class="table-icon" src='<?= ADMINURL ?>images/icons/actions/check.png' />
    <?php
    } else if ($alsoNo) {
    ?>
        <img class="table-icon" src='<?= ADMINURL ?>images/icons/actions/delete.png' />
<?php
    }
}

?>