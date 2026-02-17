<?php 

	defined('BASEPATH') OR exit('No direct script access allowed');

	include("application/third_party/fpdf/fpdfv2.php");


//--------------------------------------------------------------------------------
//  Custom Library : Fast and Sexy PDF maker
//   coded by: M.Sc. Ramiro Pedro Laura Murillo
//   dated on: 21/02/2017
//--------------------------------------------------------------------------------

//include( "absmain/fpdf/fpdf.php" );



class Fpdf_gev2 extends FPDF {
// class GenSexPdf extends FPDF {

    public $numhead = 1;
    public $numfoot = 5;

    public $LeftMargin  = 15;
    public $RightMargin = 290;
    public $width       = 177;

    public $imgWidth = 198;


    function __construct($orientation='P', $unit='mm', $size='A4')
    {
        parent::__construct( $orientation, $unit, $size );
    }

    public function isOn()
    {
        echo "custom lib: GenSexPdf loaded.<br>";
    }

    //-------------------------------------------------------------------------
    function Header()
    {
        // ojo se construye y se fija para todo el doc
        if( $this->DefOrientation == 'P' )
        {
            $this->RightMargin = 284;
            $this->width = 272;
            $this->imgWidth = 284;
        }

        // saltamos a la cabecera adecuada por hoja
        if( $this->numhead == 1 )  $this->Header1();  // formal
        if( $this->numhead == 2 )  $this->Header2();  // iconos estilizados
    }

    function Footer()
    {
        if( $this->numhead == 0 ) return;

        /*
        $this->Cell(0,10, toUTF('Página - ').$this->PageNo(), 0, 1, 'C');
        $this->Cell(0,0, "Fecha: ".date('Y-m-d\ H:i:s'), 0, 0, 'C');
        */

        // Position at 1.5 cm from bottom
        $this->SetY(-12);
        $this->SetFont('Arial','B',6);

        // Page number
       /* $this->SetDrawColor(90,90,90);
        if( $this->DefOrientation == 'L' )
            $this->Line( $this->LeftMargin, 193, $this->RightMargin, 193 );
        else
            $this->Line( $this->LeftMargin, 287, $this->RightMargin, 287 );*/

        //  $this->Cell(80,12, utf8_decode('Página - ').$this->PageNo(), 0, 0, 'C');
        // // $this->Cell(80,12, "Fecha: ".date('Y-m-d\ H:i:s'), 0, 0, 'C');
        //  $this->Cell(80,12, utf8_decode('[ PEAC ]'), 0, 0, 'C');
        
    }

    // composed function isn't derived
    function Header1()
    {
        $this->Ln(1);
        // $this->SetFont('Arial','B',9);

        //$this->Image(base_url().'assets/img/Unap.png', $this->LeftMargin-10,  10, 20);
        //$this->Image(base_url().'assets/img/infouna.png', $this->RightMargin-100,  10, 20);

        //$this->Ln(1);
        $this->SetFont('Times','B',19);
        $this->Cell( 190, 6, utf8_decode(""), 0, 0,'C',0);
        $this->Ln(6);
        $this->SetFont('Times','B',11);
        $this->Cell( 190, 6, utf8_decode(""), 0, 0,'C',0);
        $this->Ln(6);
        $this->SetFont('Times','B',12);
        $this->Cell( 190, 6, utf8_decode(""), 0, 0,'C',0);
        $this->Ln(6);
        $this->Cell( 190, 6, utf8_decode(""), 0, 0,'C',0);
        $this->SetTextColor(140,140,140);

        

       /* $this->SetTextColor(140,140,140);
        $this->Ln(6);
        $this->SetTextColor(0,0,0);
        $this->SetFont('Arial','',7);
        $this->Cell( 190, 5, utf8_decode("AV. Don Bosco S/N Rinconada Salcedo-Puno  - Teléfono: (051)-367328"), 0, 0,'C',0);*/
        
        /*$this->SetDrawColor(70,70,70);
        $this->Line( $this->LeftMargin+70, 29, $this->RightMargin-155, 29 );*/
        $this->Ln(8);
    }

    function Header2()
    {
        //$this->Image( "vriadds/pilar/imag/pilar-head.jpg", 10, 7, 190 );
        $this->SetDrawColor( 120, 120, 120 );
        $this->Line( $this->LeftMargin-5, 27, $this->RightMargin+5, 27 );
    }

    //-------------------------------------------------------------------------
    function AddPageEx( $orient='', $size='', $head=1, $foot=1 )
    {
        $this->numhead = $head;
        $this->numfoot = $foot;

        $this->AddPage( $orient, $size );
        ///$this->AddPage();
        $this->DefOrientation = $orient;
    }


    function CodeQR( $xpos, $ypos, $code, $siz=130 )
    {
        $urlCode = urlencode ( $code );
        // "http://chart.googleapis.com/chart?chs=150x150&cht=qr&chl=PedroEstuvo&.png";
        //$urlImage = "http://chart.googleapis.com/chart?"
        //          . "cht=qr&chs=$siz" ."x" ."$siz&chl=$urlCode&.png";
        $urlImage = "https://api.qrserver.com/v1/create-qr-code/?"
        . "size=$siz" ."x" ."$siz&data=$urlCode&.png";

        $this->Image( $urlImage, $xpos, $ypos);
    }

    //-------------------------------------------------------------------------
    function BarCode39( $xpos, $ypos, $code, $baseline=0.7, $height=8 )
    {

        $barChar['0'] = 'nnnwwnwnn';
        $barChar['1'] = 'wnnwnnnnw';
        $barChar['2'] = 'nnwwnnnnw';
        $barChar['3'] = 'wnwwnnnnn';
        $barChar['4'] = 'nnnwwnnnw';
        $barChar['5'] = 'wnnwwnnnn';
        $barChar['6'] = 'nnwwwnnnn';
        $barChar['7'] = 'nnnwnnwnw';
        $barChar['8'] = 'wnnwnnwnn';
        $barChar['9'] = 'nnwwnnwnn';
        $barChar['A'] = 'wnnnnwnnw';
        $barChar['B'] = 'nnwnnwnnw';
        $barChar['C'] = 'wnwnnwnnn';
        $barChar['D'] = 'nnnnwwnnw';
        $barChar['E'] = 'wnnnwwnnn';
        $barChar['F'] = 'nnwnwwnnn';
        $barChar['G'] = 'nnnnnwwnw';
        $barChar['H'] = 'wnnnnwwnn';
        $barChar['I'] = 'nnwnnwwnn';
        $barChar['J'] = 'nnnnwwwnn';
        $barChar['K'] = 'wnnnnnnww';
        $barChar['L'] = 'nnwnnnnww';
        $barChar['M'] = 'wnwnnnnwn';
        $barChar['N'] = 'nnnnwnnww';
        $barChar['O'] = 'wnnnwnnwn'; 
        $barChar['P'] = 'nnwnwnnwn';
        $barChar['Q'] = 'nnnnnnwww';
        $barChar['R'] = 'wnnnnnwwn';
        $barChar['S'] = 'nnwnnnwwn';
        $barChar['T'] = 'nnnnwnwwn';
        $barChar['U'] = 'wwnnnnnnw';
        $barChar['V'] = 'nwwnnnnnw';
        $barChar['W'] = 'wwwnnnnnn';
        $barChar['X'] = 'nwnnwnnnw';
        $barChar['Y'] = 'wwnnwnnnn';
        $barChar['Z'] = 'nwwnwnnnn';
        $barChar['-'] = 'nwnnnnwnw';
        $barChar['.'] = 'wwnnnnwnn';
        $barChar[' '] = 'nwwnnnwnn';
        $barChar['*'] = 'nwnnwnwnn';
        $barChar['$'] = 'nwnwnwnnn';
        $barChar['/'] = 'nwnwnnnwn';
        $barChar['+'] = 'nwnnnwnwn';
        $barChar['%'] = 'nnnwnwnwn';
        //-----------------------------------------------
        $wide   = $baseline;
        $narrow = $baseline / 3 ;
        $gap    = $narrow;
        //-----------------------------------------------
        $this->SetFont('Arial','',6);
        $this->Text($xpos+16, $ypos + $height + 2.3, $code);
        $this->SetFillColor(0);

        $this->Rect( $xpos-2, $ypos-1, 1+strlen($code)*4.9, $height+4 );
        //-----------------------------------------------
        $code = '*'.strtoupper($code).'*';
        for($i=0; $i<strlen($code); $i++) {
            $char = $code[$i];
            if( !isset($barChar[$char]) ) {
                $this->Error('Invalid char in code: '.$char);
            }
            $seq = $barChar[$char];
            for($bar=0; $bar<9; $bar++){
                if($seq[$bar] == 'n'){
                    $lineWidth = $narrow;
                }else{
                    $lineWidth = $wide;
                }
                if($bar % 2 == 0){
                    $this->Rect($xpos, $ypos, $lineWidth, $height, 'F');
                }
                $xpos += $lineWidth;
            }
            $xpos += $gap;
        }// en for bar code
    }
    // Adding MultiCell height

    var $widths;
    var $aligns;
    var $fonti;
    function SetWidths($w)
    {
        //Set the array of column widths
        $this->widths=$w;
    }

    function SetAligns($a)
    {
        //Set the array of column alignments
        $this->aligns=$a;
    }
    function setFontSize($f){
        $this->fonti=$f;
    }

    function Row($data)
    {
        //Calculate the height of the row
        $nb=0;
        for($i=0;$i<count($data);$i++)
            $nb=max($nb,$this->NbLines($this->widths[$i],$data[$i]));
        $h=5*$nb;
        //Issue a page break first if needed
        $this->CheckPageBreak($h);
        //Draw the cells of the row
        for($i=0;$i<count($data);$i++)
        {
            $f=$this->fonti[$i];
            $w=$this->widths[$i];
            $a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
            //Save the current position
            $x=$this->GetX();
            $y=$this->GetY();
            //Draw the border
            $this->Rect($x,$y,$w,$h);
            $this->SetFont( "Arial", '', $f );
            //Print the text
            $this->MultiCell($w,5,$data[$i],0,$a);
            //Put the position to the right of the cell
            $this->SetXY($x+$w,$y);
        }
        //Go to the next line
        $this->Ln($h);
    }

    function CheckPageBreak($h)
    {
        //If the height h would cause an overflow, add a new page immediately
        if($this->GetY()+$h>$this->PageBreakTrigger)
            $this->AddPage($this->CurOrientation);
    }


    function EstablecerFuente($nombre_f,$estilo_f,$narchivo_f)
    {
     
        $this->AddFont($nombre_f,$estilo_f,$narchivo_f);
    }

    function NbLines($w,$txt)
    {
        //Computes the number of lines a MultiCell of width w will take
        $cw=&$this->CurrentFont['cw'];
        if($w==0)
            $w=$this->w-$this->rMargin-$this->x;
        $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
        $s=str_replace("\r",'',$txt);
        $nb=strlen($s);
        if($nb>0 and $s[$nb-1]=="\n")
            $nb--;
        $sep=-1;
        $i=0;
        $j=0;
        $l=0;
        $nl=1;
        while($i<$nb)
        {
            $c=$s[$i];
            if($c=="\n")
            {
                $i++;
                $sep=-1;
                $j=$i;
                $l=0;
                $nl++;
                continue;
            }
            if($c==' ')
                $sep=$i;
            $l+=$cw[$c];
            if($l>$wmax)
            {
                if($sep==-1)
                {
                    if($i==$j)
                        $i++;
                }
                else
                    $i=$sep+1;
                $sep=-1;
                $j=$i;
                $l=0;
                $nl++;
            }
            else
                $i++;
        }
        return $nl;
    }


    public function getInstance(){
        return new Fpdf_gev2();
    }
}



	
 ?>