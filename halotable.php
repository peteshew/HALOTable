<?php
/*
    Script:     halotable.php
    Author:     Pete Shew
	Email:		pete@shew.org
    Version:    2.2
    Description -

    This class is for a table that supports the requirments of halo table displays

	It starts as a basic table with a header and body rows, but there are other options:
		- the ability to lock the header in place - this implies that the table fits on
			the visible page and has its own vertical scroll bar
		- the ability to lock the left column or columns in place - this implies that the table 
			fits within the visible width and has its own horizontal scroll bar
		- the ability to lock the right column or columns in place - this implies that the table 
			fits within the visible width and has its own horizontal scroll bar
		- the ability to set alternate rows with different background colours
		- the ability to change the style of the contents within a 'cell', e.g. 
			font style, weight and colour.
		- the ability to add hover 'tooltip' content to any cells.
		- the ability to add links to any cells
*/

class haloTable 
{
	// Apologies for spelling "colour" as "color" but it matches HTML and CSS usage
	private static $tableId = 1 ;			// Table identity
	private static $classId = 1 ;			// Computed class id
	private $tid ;							// The instance's id
	private $style = "" ;					// Build area for the table styles
	private $script = "" ;					// Build ares for any scripts
	private $header = "" ;					// Build are for the table header
	private $body = "" ;					// Build are for the table row
	private $headlock = 0 ;					// Set to 1 to lock the header in place
	private $collock = 0 ;					// Set to n>0 to lock the first n columns in place
	private $rightcollock = 0 ;				// Set to n>0 to lock the first n columns in place
	private $headcolor = '' ;				// Colour of header text, defaults to body colour	
	private $headbg = '' ;					// Background of header text, defaults to body background
	private $bodycolor = '#000' ;			// Colour of body text, defaults to black
	private $bodybg = '#FFF' ;				// Background of body text, defau;ts to white
	private $collockcolor = '' ;			// Colour of locked first columns text, defaults to body colour	
	private $collockbg = '' ;				// Background of locked first columns text, defaults to body background
	private $rightcollockcolor = '' ;		// Colour of locked first columns text, defaults to body colour	
	private $rightcollockbg = '' ;			// Background of locked first columns text, defaults to body background
	private $cornercolor = '' ;				// Colour of top left locked corner text, defaults to header text colour	
	private $cornerbg = '' ;				// Background of top left locked corner, defaults to header background
	private $rcornercolor = '' ;			// Colour of top right locked corner text, defaults to header text colour	
	private $rcornerbg = '' ;				// Background of top right locked corner, defaults to header background
	private $evenbg = '' ;					// Set to a colour to set even row alternate background
	private $oddbg = '' ;					// Set to a colour to set odd row alternate background
	private $tooltip = 0 ;					// Whether to include tooltip style
	private $linkbase = '' ;				// Base URL for links
	private $rowcellcount = 0 ;				// Number of cells added to the current body row
	private $headcellcount = 0 ;			// Number of cells added to the header
	private $headcellcountmax = 0 ;         // Maximum number of cells in a header row
	private $hscroll = 'inherit' ;          // Allow horizontal scroll, inherit or scroll
	private $vscroll = 'inherit' ;          // Allow vertical scroll, inherit or scroll
	private $whitespace = 'nowrap' ;        // How wrapping occurs in a cell
	private $display = 'table' ;			// Nee display block if scrollable
	private $hb = 0 ;						// Holder for current cells header/body status
	private $bodycellcount = 0 ; 			// Count of cells in body row
	private $tooltipstyle = '' ;			// Additional style to personalise the tooltips
	
	// ============================================================
	// The contructor sets the basic style and scripts
	
	public function __construct( $additionalClass = "") 
	{
		$this->tid = self::$tableId++ ;	// Get our unique table ID
		$this->initialise($additionalClass) ;
	}
	
	// ============================================================
	// Set the locking states for head and left and right columns
	
	public function setHeadLock($headlock=1)  { $this->headlock = $headlock ; }
	public function setColLock ( $collock = 1 ) { $this->collock = $collock ; }
	public function setRightColLock ( $rightcollock = 1 ) { $this->rightcollock = $rightcollock ; }

	// ============================================================
	// Set the colours for the body
	
	public function setBodyColor($bodycolor='#000') {$this->bodycolor = $bodycolor ;}
	public function setBodyBackground($bodybg='#FFF') {$this->bodybg = $bodybg ;}

	// ============================================================
	// Set the colours for the header
	
	public function setHeaderColor($headcolor='#000') {$this->headcolor = $headcolor ;}
	public function setHeaderBackground($headbg='#FFF') {$this->headbg = $headbg ;}
	
	// ============================================================
	// Set the colours for the locked columns
	
	public function setColLockColor($collockcolor='#000') {$this->collockcolor = $collockcolor ;}
	public function setColLockBackground($collockbg='#FFF') {$this->collockbg = $collockbg ;}

	public function setRightColLockColor($collockcolor='#000') {$this->rightcollockcolor = $collockcolor ;}
	public function setRightColLockBackground($collockbg='#FFF') {$this->rightcollockbg = $collockbg ;}

	// ============================================================
	// Set the locked corner intersection colors 
	
	public function setCornerColor($cornercolor='#000') {$this->cornercolor = $cornercolor ;}
	public function setCornerBackground($cornerbg='#FFF') {$this->cornerbg = $cornerbg ;}

	public function setRightCornerColor($rcornercolor='#000') {$this->rcornercolor = $rcornercolor ;}
	public function setRightCornerBackground($rcornerbg='#FFF') {$this->rcornerbg = $rcornerbg ;}

	// ============================================================
	// If we want hosizontal banding
	
	public function setEvenRowBackground($evenbg) {$this->evenbg = $evenbg ;}
	public function setOddRowBackground($oddbg) {$this->oddbg = $oddbg ;}
	
	// ============================================================
	// If we want a base URL for links
	
	public function setLinkBase($linkbase) {$this->linkbase = $linkbase ;}

	// ============================================================
	// If we want personalised tooltips
	
	public function setTooltipStyle($ttstyle) {$this->tooltipstyle = $ttstyle ;}

	// ============================================================
	// If we want horizontal scrolling
	
	public function setHScroll($yn=1) 
	{   
	    if ($yn)
	    {
	        $this->hscroll='scroll' ;
			$this->display = "block" ;
	    } 
	}
	
	// ============================================================
	// If we want vertical scrolling
	
	public function setVScroll($yn=1) 
	{
	    if ($yn)
	    {
	        $this->vscroll='scroll';
	    }
	   else 
	        $this->vscroll='inherit' ;
	}
	
	// ============================================================
	// The following functions add data to the table header or body cells
	// The cell data can be minimally specified as a text string
	// Alternatively, it can be an associative array with the following:
	//	text => the text for the cell (required)
	//	class => additional class
	//	style => additional style
	//	tooltip => tooltip data to be displayed on hover
	//	link -> link data to create a link in the cell
	
	// ============================================================
	// Add the header row a cell at a time
	// 		lastinrow=1 indicates that no more cell data will be provided 
	//		for the header
	
	public function addHeaderCell($celldata, $lastinrow=0) 
	{
		return $this->addOneCell(0,$celldata, $lastinrow) ;
	}

	// ============================================================
	// Add the header row using an array of cell values.
	
	public function addHeaderRow($array)
	{
		return $this->addOneRow(0,$array) ;
	}		
	
	// ============================================================
	// Add multiple rows to the header in a single call by passing
	// an array of arrays of cell values
	
	public function addHeader($headerarray)
	{
		if (!is_array($headerarray))		// Do we have a body array
			return false ;

		foreach($headerarray as $rowarray)
		{
			if (!is_array($rowarray))	// Do we have a row array
				return false ;
			if (!$this->addOneRow(0,$rowarray))
				return false ;
		}
		return true ;
	}
	// ============================================================
	// Add a body row a cell at a time
	// 		lastinrow=1 indicates that no more cell data will be provided for the
	//		currentrow
	
	public function addCell($text, $lastinrow=0)
	{
		return $this->addOneCell(1,$text, $lastinrow) ;
	}

	// ============================================================
	// Add a body row using an array of cell values.
	
	public function addRow($rowarray)
	{
		return $this->addOneRow(1,$rowarray) ;
	}
	
	// ============================================================
	// Add multiple rows to the body in a single call by passing
	// an array of arrays of cell values
	
	public function addBody($bodyarray)
	{
		if (!is_array($bodyarray))		// Do we have a body array
			return false ;

		foreach($bodyarray as $rowarray)
		{
			if (!is_array($rowarray))	// Do we have a row array
				return false ;
			if (!$this->addOneRow(1,$rowarray))
				return false ;
		}
		return true ;
	}

	// ============================================================
	// End a row. This is an alternative to setting lastinrow,
	
	public function endRow()
	{
//		$count = &$this->rowcellcount ;		
		if ($this->hb==0)
		{
			$dest = &$this->header ;		// but we could also put it in the header
			if ($this->headcellcount > $this->headcellcountmax)
				$this->headcellcountmax = $this->headcellcount ;
			$this->headcellcount = 0 ;
		}
		else 
		{
			$dest = &$this->body ;			// default is in the body
			// Add extra blank cells to complete the line to match the number of headees if less.
			while ($this->rowcellcount < $this->headcellcountmax)
			{
				$dest .= "<td></td>" ;	
				$this->rowcellcount++ ;
				break ;
			}
			$this->rowcellcount = 0 ;
		}
		
		$dest .= "</tr>\n" ;			// and add the row end.
	}
	
	// ============================================================
	// Add a single cell to the header or the body
	
	private function addOneCell($hb, $celldata, $lastinrow)
	{
		// Get the current count of header of body cells
		$this->hb = $hb ;
		$dest = &$this->body ;				// default is in the body
		$count = &$this->rowcellcount ;		
		if ($this->hb==0)
		{
			$dest = &$this->header ;		// but we could also put it in the header
			$count = &$this->headcellcount ;
		}

//		$simple = true ;
		$colspan = 1 ;
		if (is_array($celldata))			// is it complex celldata
		{
			if (!isset($celldata['text']))	// We must have text, even if blank
				return false ;
			if (isset($celldata['tooltip']))
				$this->tooltip=1 ;			// Set so we get the tooltip CSS included
			$text = &$celldata['text'] ;
//			$simple = false ;
		}
		else
			$text = &$celldata ;
		
		// Set the table cell type
		$ctype = "td" ;						// default is a <td> 
		if (($hb==0) || (($this->collock!=0) && ($this->collock>$this->rowcellcount)))
			$ctype = "th" ;					// unless the header or a locked column one which is also a <th>

		// Check whether a fixed column cell
		$cclass = "" ; $data_col_index = "" ;
		if (($this->collock > 0) && ($count < $this->collock))
		{
			$cclass .= " class='fixed-col'" ;
			$data_col_index = " data-col-index=\"{$count}\"" ;
		} else if ($hb>0)
		{
			if (($this->rightcollock > 0) && ($count >= ($this->headcellcountmax - $this->rightcollock)))
			{
				$cclass .= " class='fixed-rcol'" ;
				$data_col_index = " data-rcol-index=\"{$count}\"" ;
			}
		}

		// Calculate the class to apply, if any
		$class = '' ;						// default is no class
		if (isset($celldata['class'])) 				 
			$class .= $celldata['class'] ;	// add any additional class
		if (isset($celldata['tooltip']))
			$class .= ' halotooltip' ;		// and  we might need tooltip
			
		// Start to build the HTML for the cell
		$cell = "<{$ctype}{$cclass}{$data_col_index}" ;				// start the HTML
		if (isset($celldata['colspan']))
		{
			$colspan = $celldata['colspan'] ;
			$cell .= " colspan='{$colspan}'" ;	// span some columns
		}
		$cell .= "><div" ;
		
		if ($class != '')
			$cell .= " class='{$class}'" ;	// add the class if needed
			
		if (isset($celldata['style']))
			$cell .= " style='{$celldata['style']}'" ;	// add additional style if needed

		if (isset($celldata['link']))
		{
			$cell .= "><a href='{$this->linkbase}{$celldata['link']}'" ;
			if (isset($celldata['target']))
				$cell .= " target='{$celldata['target']}'" ;
			$cell .= ">{$text}</a>" ;
		}
		else 	
			$cell .= ">{$text}" ;				// add the text for the cell
			
		if (isset($celldata['tooltip']))
			$cell .= "<span class='halotooltiptext'>{$celldata['tooltip']}</span>" ;
		$cell .= "</div>" ;
		$cell .= "</{$ctype}>" ;		// finish off the html for the cell
		
		// Add the cell to the row 
		if ($count == 0)					// if the first cell the we need to start a row
		    $dest .= "<tr>" ;
		$count += $colspan ;			
		$dest .= $cell 	;					// add the html for the cell
		if ($lastinrow)						// is it the last cell to be added for this row
			$this->endRow() ;
		return true ;
	}
	
	// ============================================================
	// Add a row to either the header or a body row
	
	private function addOnerow($hb,$array) 
	{	
		if (!is_array($array))			// it must be an array
			return false ;
		$rem = count($array) ;			// get the number of cells
		$lastinrow = 0 ;	
		
		// Process the array adding cells as we go
		foreach($array as $celldata)
		{
			if (0 === -- $rem)			// if the last one
				$lastinrow = 1 ;		// then set as last in row
			if (!$this->addOneCell($hb, $celldata,	$lastinrow))
				return false ;		// if it didn't work
		}			
		return true ;	
	}

	// ============================================================
	// ============================================================
	// ============================================================
	// This will create the table on the web page.
	// ============================================================

	public function renderTable() 
	{
		// Sort out any default colours
		if ($this->headbg == '') $this->headbg = $this->bodybg ;
		if ($this->headcolor == '') $this->headcolor = $this->bodycolor ;
		if ($this->collockbg == '') $this->collockbg = $this->bodybg ;
		if ($this->collockcolor == '') $this->collockcolor = $this->bodycolor ;
		if ($this->cornerbg == '') $this->cornerbg = $this->headbg ;
		if ($this->cornercolor == '') $this->cornercolor = $this->headcolor ;
		if ($this->rightcollockbg == '') 
		{
			if ($this->collockcolor != '') $this->collockcolor ;
			else $this->bodybg ; 
		}
		if ($this->rightcollockcolor == '') 
		{
			if ($this->collockbg != '') $this->collockbg ;
			else $this->bodycolor ; 
		}
		if ($this->rcornerbg == '') $this->rcornerbg = $this->cornerbg ;
		if ($this->rcornercolor == '') $this->rcornercolor = $this->cornercolor ;

		$tableid = "halotable{$this->tid}" ;
		// Add additional styles to the table
		
		// Even and odd banding
		if ($this->evenbg != '')
			$this->addNthRowStyle('even', $this->evenbg) ;
		if ($this->oddbg != '')
			$this->addNthRowStyle('odd', $this->oddbg) ;
			
		// Column and header locking	
		if ($this->headlock)
			$this->addHeadLockStyle() ;
		if ($this->collock)
			$this->addColLockStyle() ;
		if ($this->headlock && $this->collock)
			$this->addCornerLockStyle() ;
		if ($this->rightcollock)
			$this->addRightColLockStyle() ;
		if ($this->headlock && $this->rightcollock)
			$this->addRightCornerLockStyle() ;
			
		// Tooltip style	
		if ($this->tooltip)
			$this->addToolTipStyle() ;
			
		$this->resolveStyle() ;
		
		// This is where the table HTML is sent to the browser
		if ($this->script |= '')
		    echo "<script>\n" . $this->script . "</script>\n" ; // Output the script
		echo "<style>\n" . $this->style . ".{$tableid} th,td {padding-right: 3px !important;}\n</style>\n" ;	// Output the style
		
		// Start the table
	    echo "<table id='{$tableid}' class='{$tableid}'>\n" ;
		
		// Output the header row(s)
		// Add an extra number of spanned columns to the last header if needed
		
		echo "<thead>" ; 
		$this->displayRows($this->header) ;
		echo "</thead>\n" ;
		
		// Output the body
		echo "<tbody>\n" ;
		echo $this->body ;
		echo "</tbody>\n" ;
		
		// And finish off
		echo "</table>\n" ;
//		echo "</div>\n" ;
	
        // ── Inline JS: compute & apply sticky left offsets ─────────────── //
        // Using requestAnimationFrame ensures layout is complete before we measure.

		if (($this->collock > 0) || ($this->rightcollock > 0))
		{
			echo <<<JS
<script>
(function () {
	var wrapper = document.getElementById('{$tableid}');
	if (!wrapper) return;

	function applyOffsets() {
		if ({$this->collock}>0)
		{
			var fixedCount = {$this->collock};
			if (fixedCount > 0)
			{

				// Collect all cells with data-col-index for each column index
				var offsets = [];
				for (var ci = 0; ci < fixedCount; ci++) {
					var ref = wrapper.querySelector('[data-col-index="' + ci + '"]');
					offsets[ci] = ref ? ref.clientWidth : 0 ; 
				}

				// Build cumulative left values
				var cumulative = [0];
				for (var i = 1; i < fixedCount; i++) {
					cumulative[i] = cumulative[i - 1] + offsets[i - 1];
				}

				// Apply to every fixed cell
				var cells = wrapper.querySelectorAll('.fixed-col[data-col-index]');
				cells.forEach(function (cell) {
					var idx = parseInt(cell.getAttribute('data-col-index'), 10);
					cell.style.left = cumulative[idx] + 'px';
				});
			}
		}
		if ({$this->rightcollock}>0)
		{
			var maxcolno = {$this->headcellcountmax} - 1 ;
			var fixedCount = {$this->rightcollock};
			var tablewidth = wrapper.clientWidth ;

			if (fixedCount > 0)
			{
				// There is no configuration for the last header(s)
				var heads = wrapper.getElementsByTagName("thead")[0].getElementsByTagName("th") ;
				var hnum = heads.length ;
				for (var ci = hnum - 1; ci > maxcolno - fixedCount ; ci--)
				{
					if (!heads[ci].classList.contains("fixed-rcol"))
					{
						heads[ci].classList.add("fixed-rcol") ;
						heads[ci].setAttribute("data-rcol-index", ci) ;
					}
				}

				// Collect all cells with data-rcol-index for each column index
				var offsets = [];
				for (var ci = 0; ci < fixedCount; ci++) {
					var ref = wrapper.querySelector('[data-rcol-index="' + (maxcolno-ci) + '"]');
					offsets[ci] = ref ? ref.clientWidth : 0 ; 
				}

				// Build cumulative left values
				var cumulative = [tablewidth, tablewidth - offsets[0]];
				for (var i = 1; i < fixedCount; i++) {
					cumulative[i+1] = cumulative[i] - offsets[i];
				}

				// Apply to every fixed cell
				var cells = wrapper.querySelectorAll('.fixed-rcol');
				cells.forEach(function (cell) {
					var idx = parseInt(cell.getAttribute('data-rcol-index'), 10);
					var frig = idx - maxcolno ;
					cell.style= "left: " + (cumulative[maxcolno - idx + 1] - frig  ) + "px; right: " + cumulative[maxcolno - idx] + "px; ";
				});
			}
		}
	}

	// Run after first paint
	requestAnimationFrame(function () {
		applyOffsets();
		// Re-run if fonts / images change layout
		if (typeof ResizeObserver !== 'undefined') {
			var ro = new ResizeObserver(applyOffsets);
			ro.observe(wrapper);
		}
	});
})();
</script>
JS;
		}
	}


	// ============================================================
	// Display rows 
	private function displayRows($rows)
	{

		$R = explode("\n",$rows) ;
		$lastrow = count($R) - 1 ;

		// Remove any trailing blank rows.
		while (strlen ($R[$lastrow]) < 2)
			$lastrow-- ;
	
		// Output aall but the last one
		for ($i=0; $i<$lastrow; $i++)
			echo $R[$i] ;
		
		echo "<!-- " . print_r($R[$lastrow], 1) . " -->\n" ;
		echo $R[$lastrow] ;
	}
	
	// ============================================================
	// Add the CSS fo lock the header
	
	private function addHeadLockStyle()
	{
		$wrap = ".halotable{$this->tid}" ;
		$this->style .= "\n/* Freeze the header */\n" ;
	
		$this->style .= "{$wrap} thead th {\n" .
		  "  position: sticky;\n  top: 0;\n  z-index: 3; /* Keeps headers above data */\n" .
		  "  background: ~headbg~ ; /* Background color required to prevent transparency */\n" .
		  "  color: ~headcolor~ ; \n" .
//		  "  padding: 0 ;\n" .
		  "}\n\n" ;
	}
	
	
	// ============================================================
	// Add the CSS to lock the first column(s)
	
	private function addColLockStyle()
	{
		$wrap = ".halotable{$this->tid}" ;

		$this->style .= "/* Freeze the left column(s) */\n" ;
		
		$this->style .= "{$wrap} tbody th.fixed-col, {$wrap} thead th.fixed-col { \n" .
			" position: sticky;\n" .
			" z-index: 1;\n" .
			" background-color: ~collockbg~; \n" .
			" color: ~collockcolor~; \n" .
			"}\n\n" ;
	}
	
	// ============================================================
	// Add the CSS to lock the last column(s)
	
	private function addRightColLockStyle()
	{
		$wrap = ".halotable{$this->tid}" ;

		$this->style .= "/* Freeze the right column(s) */\n" ;
		
		$this->style .= "{$wrap} tbody td.fixed-rcol { \n" .
			" position: sticky;\n" .
			" z-index: 1;\n" .
			" background-color: ~rightcollockbg~ !important; \n" .
			" color: ~rightcollockcolor~; \n" .
			"}\n\n" ;
	}
	
	// ============================================================
	// Add the CSS to lock the top left corner
	
	private function addCornerLockStyle()
	{
		$wrap = ".halotable{$this->tid}" ;

		$this->style .= "/* Sticky header AND fixed column (corner)) */\n" ;
		
		$this->style .= "{$wrap} thead th.fixed-col { \n" .
			" z-index: 4;\n" .
			" background-color: ~cornerbg~;\n" .
			" color: ~cornercolor~;\n" .
			"}\n\n" ;
	}

	// ============================================================
	// Add the CSS to lock the top fight corner
	
	private function addRightCornerLockStyle()
	{
		$wrap = ".halotable{$this->tid}" ;

		$this->style .= "/* Sticky header AND fixed right column (corner)) */\n" ;
		
		$this->style .= "{$wrap} thead th.fixed-rcol { \n" .
			" z-index: 4;\n" .
			" background-color: ~rcornerbg~;\n" .
			" color: ~rcornercolor~;\n" .
			"}\n\n" ;
	}

	// ============================================================
	// Add the Nth row CSS for horizontal banding
	
	private function addNthRowStyle($sel, $colr)
	{
		$wrap = ".halotable{$this->tid}" ;
		$this->style .= "{$wrap} tbody tr:nth-child({$sel}) td {background:{$colr};}\n" ;
	}		
	
	// ============================================================
	// Replace placeholders in the style with the contents of the 
	// named proerties of this class.
	//	e.g. ~headbg~ will be repaced with the value of $this->headbg
	
	private function resolveStyle()
	{
		$this->style = preg_replace_callback("/~([a-z]+)~/", function ($matches) 
		{
			if (isset($this->{$matches[1]}))
				return $this->{$matches[1]} ;
			else 
				return "~{$matches[1]}~" ;
		}, $this->style) ;
	}

	// ============================================================
	// Called to create a css style for one or more cells
	// The name of the class to be used is returned
	
	public function makeCellStyle($css) { return $this->makeCellClass($css) ; }
	public function makeCellClass($css)
	{
		$class = "halo_" . $this->tid . "_"  . self::$classId++ ;
		$this->style .= ".{$class} {{$css}}\n" ;
		return $class ;
	}

	// ============================================================
	// Set up the basic script and style information 
	
	protected function initialise( $additionalClass)
	{	
		// Set up the basic style
		// Placeholders can be included by surrounding a valiable name with ~
		//	e.g. ~headbg~ will be replaced by the contents of $this->headbg

$wrap = ".halotable{$this->tid}" ;
$this->style = <<<_EOT
{$wrap}  {
 position: relative;
 overflow: auto; 
 font-family: system-ui, -apple-system, 'Segoe UI', sans-serif;
 font-size: 14px;
 -webkit-overflow-scrolling: touch;
 border-collapse:collapse;
 border:0;
 font-size:10pt;
 width:initial;
 overflow-y:~vscroll~; 
 overflow-x:~hscroll~;
 table-layout: auto;
 display: ~display~;

}

_EOT ;

if (is_array($additionalClass))
	foreach($additionalClass as $cls)
		$this->style .= "{$wrap} {$cls}}\n" ;
else
	$this->style .= "{$wrap} {$additionalClass}\n" ;

$this->style .= <<<_EOT

{$wrap} th a {
 color:white;
 text-decoration: underline;
}
{$wrap} td a {
 color:#2770A3;
 text-decoration: underline;
 font-weight: bold; 
}

/* -- All cells --------------------------*/
{$wrap} td,{$wrap} th{
 text-align:left;
 vertical-align:top;
 white-space: ~whitespace~;
 border:0;
}

{$wrap} th:last-child,
{$wrap} td:last-child {
 border-right: none;
}

{$wrap} thead th{
 background:~headbg~;
 color:~headcolor~;
 height:20px;
}

{$wrap} tbody td {
 background:~bodybg~;
 color:~bodycolor~;
}
{$wrap} tbody th{font-weight: normal;}

_EOT;

        $this->script = "" ;
	}

	// ============================================================
	// Add the CSS for tooltips
	
	private function addTooltipStyle()
	{
		$this->style .= <<<'_EOT'
.halotooltip{
 position:relative;
 display:inline-block;
}
.halotooltip .halotooltiptext{
 visibility:hidden;
 opacity:0;
 transition:opacity 1s;
 font:normal 12px Verdana, sans-serif;
 background-color:white;
 color:black;
 text-align:left;
 border-radius:3px;
 /* border: 2px solid black; */
 padding:1px 3px;
 width:max-content;
 position:absolute;
 z-index:99;
 top:23px;
 left:25px;
}
.halotooltip:hover .halotooltiptext{
 visibility: visible;
 opacity:1;
}

_EOT;

	if ($this->tooltipstyle != "") 
		$this->style .= '.halotooltip .halotooltiptext{ ' . $this->tooltipstyle . ';\n' ;

	}
}
?>