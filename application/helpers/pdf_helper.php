<?php

/*
Calling :  get_pdf($html, 'demo.pdf');
*/
function get_pdf($html, $file_name = "download.pdf")
{
    require_once('dompdf/dompdf_config.inc.php');
    $dompdf = new DOMPDF();
    $dompdf->load_html($html);
    $dompdf->render();
    $dompdf->stream($file_name);
}