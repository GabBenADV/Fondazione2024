<?php

/**
 * Excel Class
 * Gestore degli Excel
 *
 * @version Revisione 2018-09-25
 *
 * @author Facchin Stefano
 */
if (!defined("_VALID_PHP"))
    die('Direct access to this location is not allowed.');

class Excel
{
    private $manager;
    public $currentSheet;
    private $sheetNumber = 0;

    private $ALIGNMENT; // Contain the alignment of body
    private $HAS_HEAD; //Contains true/false if current sheet contain header
    private $HAS_NAME_ROW; //Contain true/false if there is or not name row
    private $ALT_COLOR; //Contain false/ HEX of alternate color
    private $ALT_COLOR_DEFAULT = 'a8c6f7';

    public $max_row;
    public $max_column;
    public $DateTimeCol = array();
    public $DateCol = array();
    public $NumberCol = array();

    function __construct()
    {
        require_once('PHPExcel/PHPExcel.php');
        $this->manager = new PHPExcel();
    }

    //INTERNAL SETTINGS

    /** Set internal alignment of Excel
     * 
     *  @param value: center, right, left
     */
    public function setAlign($value)
    {

        switch ($value) {
            case 'center':
                $this->ALIGNMENT = array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                break;
            case 'right':
                $this->ALIGNMENT = array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                break;
            case 'left':
                $this->ALIGNMENT = array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                break;
        }
    }

    /**
     * Select alternate color line
     * 
     * @param color: color of alternate row (NB. without #)
     */
    public function setAltColor($color = false)
    {

        if ($color)
            $this->ALT_COLOR = $color;
        else
            $this->ALT_COLOR = $this->ALT_COLOR_DEFAULT;
    }

    public function setDateTimeCols($cols)
    {
        $this->DateTimeCol = $cols;
    }

    public function setNumberCols($cols)
    {
        $this->NumberCol = $cols;
    }

    public function setDateCols($cols)
    {
        $this->DateCol = $cols;
    }
    //UTILITY

    // Retrive a new sheet
    public function getNewSheet()
    {

        if ($this->sheetNumber > 0)
            $this->manager->createSheet();
        $this->currentSheet = $this->manager->setActiveSheetIndex($this->sheetNumber++);
        $this->ALIGNMENT = array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $this->HAS_HEAD = false;
        $this->HAS_NAME_ROW = false;
        $this->ALT_COLOR = false;
        $this->max_row = 1;
        $this->max_column = 0;
    }

    /** Insert title of the sheet
     * 
     * @param name: name which you want to set inside current sheet
     */
    public function setSheetTitle($name)
    {
        $name = empty($name) ? "Foglio 1" : $name;
        $this->currentSheet->setTitle(html_entity_decode($name));
    }

    /** Insert autosize in a column interval or in all column if you want
     * 
     * @param start: column from
     * @param end: column to
     */
    public function setAutosize($start = false, $end = false)
    {

        $start = $start ? $start : 0;
        $end = $end ? $end : $this->max_column;
        foreach (range($start, $end) as $columnID)
            $this->currentSheet->getColumnDimension(PHPExcel_Cell::stringFromColumnIndex($columnID))->setAutoSize(true);
    }

    //PART CREATION

    /**
     * Add the header
     * 
     * @param text: Text to insert in the header
     * @param color: color in hexadecimal to insert (NB. without #)
     */
    public function addHeader($text, $color = 'a8c6f7')
    {

        $this->HAS_HEAD = true;
        $this->currentSheet->setCellValueExplicit("A1", html_entity_decode($text), PHPExcel_Cell_DataType::TYPE_STRING);
        $style = array(
            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            ),
            'font'  => array(
                'bold'  => true,
            )
        );
        $style['fill'] = array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => $color)
        );
        $this->currentSheet->getStyle('A1')->applyFromArray($style);
        $this->max_row = 2;
    }


    /**
     * Allow to insert a row with name of column from a column or from the start
     * 
     * @param datas: array di elementi per inserire i titoli della colonna
     * @param from: select column to start else start from 'A'
     */
    public function addNameRow($datas, $from = false, $fromrow = null)
    {

        $this->HAS_NAME_ROW = true;
        $letter = $from ? $from : 0;
        $row = !is_null($fromrow) ? $fromrow : ($this->HAS_HEAD ? 3 : 1);
        foreach ($datas as $d) {
            $cLetter = PHPExcel_Cell::stringFromColumnIndex($letter);
            $this->currentSheet->setCellValueExplicit("{$cLetter}{$row}", html_entity_decode($d, ENT_QUOTES, "UTF-8"), PHPExcel_Cell_DataType::TYPE_STRING);
            $this->currentSheet->getStyle("{$cLetter}{$row}")->getFont()->setBold(true);
            $letter++;
        }
        $this->max_column = ($letter > $this->max_column) ? ($letter - 1) :  $this->max_column;
        $this->max_row = ($from) ? $this->max_row : ($this->HAS_HEAD ? 4 : 2);
    }

    /**
     * Insert value in a cell specified
     * 
     * @param row: row of cell
     * @param column: column of cell
     * @param value: value to insert in a cell
     */
    public function addValue($row, $column, $value)
    {
        $columnLetter = PHPExcel_Cell::stringFromColumnIndex($column);

        if (!empty($value)) {
            if (in_array($columnLetter, $this->DateTimeCol)) {
                if ($value !== '0000-00-00 00:00:00') {
                    $datetime = DateTime::createFromFormat('Y-m-d H:i:s', $value);
                    $this->currentSheet->setCellValue($columnLetter . $row, PHPExcel_Shared_Date::PHPToExcel($datetime));
                } else
                    $this->currentSheet->setCellValueExplicit($columnLetter . $row, html_entity_decode($value, ENT_QUOTES, "UTF-8"), PHPExcel_Cell_DataType::TYPE_STRING);
            } else if (in_array($columnLetter, $this->DateCol)) {
                if ($value !== '0000-00-00') {
                    $date = DateTime::createFromFormat('Y-m-d', $value);
                    $this->currentSheet->setCellValue($columnLetter . $row, PHPExcel_Shared_Date::PHPToExcel($date));
                } else
                    $this->currentSheet->setCellValueExplicit($columnLetter . $row, html_entity_decode($value, ENT_QUOTES, "UTF-8"), PHPExcel_Cell_DataType::TYPE_STRING);
            } else if (in_array($columnLetter, $this->NumberCol)) {
                $this->currentSheet->setCellValueExplicit($columnLetter . $row, html_entity_decode($value, ENT_QUOTES, "UTF-8"), PHPExcel_Cell_DataType::TYPE_NUMERIC);
            } else {
                $this->currentSheet->setCellValueExplicit($columnLetter . $row, html_entity_decode($value, ENT_QUOTES, "UTF-8"), PHPExcel_Cell_DataType::TYPE_STRING);
            }
        }
        if ($column > $this->max_column)
            $this->max_column = $column;
        if ($row > $this->max_row)
            $this->max_row = $row;
        if (in_array($columnLetter, $this->DateTimeCol))
            $this->currentSheet->getStyle($columnLetter . $row)->getNumberFormat()->setFormatCode('yyyy-mm-dd hh:mm');
    }

    /**
     * Insert a value array in a row specified and if you want also from a specified column
     * 
     * @param values: row of cell
     * @param row: column of cell
     * @param col: value to insert in a cell
     */
    public function addRowValue($values, $row, $col = false)
    {

        $values = array_values($values);
        for ($column = empty($col) ? 0 : $col, $offset = 0, $count = count($values); $offset < $count; $column++, $offset++)
            $this->addValue($row, $column, $values[$offset]);
        $style = array();
        if ($this->ALT_COLOR)
            if ($row % 2 === 0)
                $style['fill'] = array(
                    'type' => PHPExcel_Style_Fill::FILL_SOLID,
                    'startcolor' => array('rgb' => $this->ALT_COLOR)
                );
        $style['alignment'] = $this->ALIGNMENT;

        $columnStartLetter = PHPExcel_Cell::stringFromColumnIndex($col);
        $columnEndLetter = PHPExcel_Cell::stringFromColumnIndex($column);

        $this->currentSheet->getStyle("{$columnStartLetter}{$row}:{$columnEndLetter}{$row}")->applyFromArray($style);
    }

    public function addColumnValue($data, $col = false)
    {

        $row = $this->HAS_HEAD ? 3 : 1;
        if ($col > $this->max_column)
            $this->max_column = $col;
        $col = $col ? $col : $this->max_column;
        foreach ($data as $d) {
            $this->addValue(++$row, $col, $d);
        }
        if ($row > $this->max_row)
            $this->max_row = $row;
    }

    /**
     * Take the input and create row of name and the body of the function
     * 
     * @param sql: sql to execute
     */
    public function addBodySQL($sql)
    {

        global $db;

        $rows = $db->query($sql);
        if (!empty($rows)) {
            $this->addNameRow(array_keys($rows[0]));
            foreach ($rows as $row)
                $this->addRowValue($row, $this->max_row++);
        }
    }

    /**
     * Take an array and insert it in the body once for row
     * 
     * @param datas: array of array with data to insert
     */
    public function addBody($datas)
    {

        foreach ($datas as $d)
            $this->addRowValue($d, $this->max_row++);
    }
    /**
     * Merges the cells of the header
     * 
     * @param datas: array of array with data to insert
     */
    public function mergeRow($row = false, $start_col = false, $end_col = false)
    {
        $row = $row ? $row : 1;
        $start_col = $start_col ? $start_col : 0;
        $end_col = $end_col ? $end_col : $this->max_column;

        $columnStartLetter = PHPExcel_Cell::stringFromColumnIndex($start_col);
        $columnEndLetter = PHPExcel_Cell::stringFromColumnIndex($end_col);

        $this->currentSheet->mergeCells("{$columnStartLetter}{$row}:{$columnEndLetter}{$row}");
    }

    /**
     * Create and download file with argument filename
     * 
     * @param name_file: name of file to download
     * @param saveonly: specify is download a file or a path where save file without download
     */
    public function download($name_file, $saveonly = false)
    {

        global $appsec;

        for ($i = 0; $i < $this->sheetNumber; $i++) {
            $this->currentSheet = $this->manager->setActiveSheetIndex($i);
            if ($this->HAS_HEAD)
                $this->mergeRow();
            $this->setAutosize();
        }

        $objWriter = new PHPExcel_Writer_Excel2007($this->manager);

        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=$name_file.xlsx");
        header('Cache-Control: max-age=0');
        ob_end_clean();
        if (!$saveonly) {
            $filePath = UPLOADPATH . rand(0, getrandmax()) . rand(0, getrandmax()) . ".tmp";
        } else {
            $filePath = UPLOADPATH . $saveonly . "$name_file.xlsx";
        }

        $objWriter->save($filePath);

        $appsec->writeLog("Excel $name_file created", "EXCEL");
        if (!$saveonly) {
            readfile($filePath);
            unlink($filePath);
            exit();
        } else {
            ob_clean();
            header('Content-Type: application/json');
            ob_end_clean();
            return true;
        }
    }

    /**
     * Create a quick excel with other function, useful for example and quick excel
     * 
     * @param data_sheet:  array( sheet_name =>('sql' => sql_data NECESSARY
     *                                          'head' => header OPTIONAL
     *                                          'headcolor' => header_color (HEX) OPTIONAL
     *                                          'altcolor' => alternate_row_color (HEX) OPTIONAL
     *                                          'alignment' => center|right|left OPTIONAL
     *                                          )...
     *                       )
     * @param namefile: name of file to save
     * @param download: true or false if you want download
     * @param saveonly: false non fa nulla altrimenti salva il file nel percorso specificato e non lo fa scaricare
     */
    public function quickXLS($namefile, $data_sheets, $download, $saveonly = false)
    {

        global $db;
        if (!empty($data_sheets)) {
            foreach ($data_sheets as $nSheet => $data) {
                $list = $db->query($data['sql']);
                if (!empty($list)) {
                    $names = array_keys($list[0]);

                    //Creo un foglio
                    $this->getNewSheet();

                    //Impostazioni base
                    $this->setSheetTitle($nSheet);
                    if (isset($data['alignment']))
                        $this->setAlign($data['alignment']);
                    if (isset($data['altcolor']))
                        $this->setAltColor($data['altcolor']);

                    //Aggiungo l'header se serve
                    if (isset($data['head']))
                        $this->addHeader($data['head'], isset($data['headcolor']) ? $data['headcolor'] : 'FFFFFF');

                    //Inserisco nome colonne
                    $this->addNameRow($names);

                    //Inserisco i dati
                    $this->addBody($list);

                    //Metto l'autosize in tutto
                    //$this->setAutosize();

                    //if ($this->HAS_HEAD) {
                    //$this->mergeRow();
                    //}
                }
            }
            if ($download)
                $this->download($namefile, $saveonly);
        } else
            die("Nessun excel da creare");
        return;
    }
}
