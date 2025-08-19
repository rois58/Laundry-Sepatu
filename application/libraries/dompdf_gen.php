<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
* Name:  DOMPDF
* 
* Description:  This is a Codeigniter library which allows you to convert HTML to PDF with the DOMPDF library
* 
*/

use Dompdf\Dompdf;

class Dompdf_gen {
    
    public function __construct() {
        // Memanggil autoloader DomPDF
        require_once APPPATH.'third_party/dompdf/autoload.inc.php';
        
        // Membuat instance baru DomPDF
        $pdf = new Dompdf();
        
        $CI =& get_instance();
        $CI->dompdf = $pdf;
    }
}
