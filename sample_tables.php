<?php
ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
require_once "halotable.php" ;

$words = "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna" .
		"aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. " . 
		"Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint " .
		"occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum." .
		"Sed ut perspiciatis, unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam " .
		"eaque ipsa, quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt, explicabo. Nemo enim ipsam " .
		"voluptatem, quia voluptas sit, aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos, qui ratione " .
		"voluptatem sequi nesciunt, neque porro quisquam est, qui dolorem ipsum, quia dolor sit amet consectetur adipisci[ng] " .
		"velit, sed quia non numquam [do] eius modi tempora inci[di]dunt, ut labore et dolore magnam aliquam quaerat voluptatem. " .
		"Ut enim ad minima veniam, quis nostrum[d] exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea " .
		"commodi consequatur? [D]Quis autem vel eum i[r]ure reprehenderit, qui in ea voluptate velit esse, quam nihil molestiae " .
		"consequatur, vel illum, qui dolorem eum fugiat, quo voluptas nulla pariatur? " .
		"At vero eos et accusamus et iusto odio dignissimos ducimus, qui blanditiis praesentium voluptatum deleniti atque corrupti, " .
		"quos dolores et quas molestias excepturi sint, obcaecati cupiditate non provident, similique sunt in culpa, qui officia " .
		"deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem reru[d]um facilis est e[r]t expedita distinctio. " .
		"Nam libero tempore, cum soluta nobis est eligendi optio, cumque nihil impedit, quo minus id, quod maxime placeat " .
		"facere possimus, omnis voluptas assumenda est, omnis dolor repellend[a]us. Temporibus autem quibusdam et aut officiis " .
		"debitis aut rerum necessitatibus saepe eveniet, ut et voluptates repudiandae sint et molestiae non recusandae. Itaque " .
		"earum rerum hic tenetur a sapiente delectus, ut aut reiciendis voluptatibus maiores alias consequatur aut perferendis " .
		"doloribus asperiores repellat." ;
$WdArray = explode(" ", $words) ;
//print_r($WdArray) ;
$matrix = array() ;

for ($x=0; $x<4; $x++)
{
	$off = 0 ;
	for ($i=0; $i<9; $i++)
	{
	
		array_push($matrix, array_slice($WdArray,$off,30)) ;
		$off += 30 ;
	}
}	
$text = $matrix[3][7] ;
$matrix[3][7] = array(
		"text"=>$text, 
		"style"=>"color:green;", 
		"tooltip"=>'This is a tooltip added to the matrix of<br>words used to populate the grid'
	) ; 

?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HALO Table Demo</title>
</head>
<body>
<h1>HALO table demo</h1>
<?php

// A simple table with no scrolling. It has a link and a tooltip
?>
<p> This is a simple table with a single header column spanned across the full width and centred. Note the use of a high number in
the colspan to span to the end of the row. The first row has a link in the third column and
the second row has a tooltip im the third column (hover over it).</p> 
<p>These tables all have a border set to make it easier to see the boundaries. This table's border is red (#C04040).</p>  
<?php

$T1 = new haloTable("border: 7px solid #C04040 ; margin: 07px ;") ;
$T1->setHeaderColor('#FFF') ;
$T1->setHeaderBackground('#804040') ;
$T1->setBodyBackground('#FF0') ;
$T1->setEvenRowBackground('#E8E8E8') ;
$T1->addHeaderCell(array("text"=>"Table 1","style"=>"text-align:center;","colspan"=>"99" ),1) ;

$T1->addBody( array (array( "2021", "12/5/2026", array("text"=>"An event", "link"=>"https://shews.uk" )),    
					array( "2022", "12/5/2026", array("text"=>"Another event","tooltip"=>"Woohoo!" )))) ;   
$T1->renderTable() ;

// A simple table with no scrolling and two headers with spanning
?>
<p> This is a also simple table but with two headers. The first is similar to the first table and the second has colimn labels.</p> 
<p>This table's border is blue (#0574A4), the same as the header background.</p>
<?php

$T2 = new haloTable("border: 7px solid #0574A4 ; margin: 7px ;") ;
$T2->setHeadLock() ;
$T2->setHeaderColor('#FFF') ;
$T2->setHeaderBackground('#0574A4') ;
$T2->setBodyBackground('#FFF') ;
$T2->setEvenRowBackground('#E8E8E8') ;

if(0) {
	$T2->addHeaderCell(array("text"=>"Table 2","style"=>"text-align:center;"),1) ;
	$T2->addHeaderCell("Date") ;
	$T2->addHeaderCell("Event",1) ;
} else {
	$T2->addHeader(array(array(array("text"=>"Table 2","style"=>"text-align:center;","colspan"=>"3")),array("Year","Date","Event"))) ;
}
$T2->addRow( array( "2021", "12/5/2026", "An event" )) ;   
$T2->addRow( array( "2022", "12/5/2026", "Another event " )) ;   
$T2->renderTable() ;

// A large table bounded by a DIV to control the size 
// This has frozen header and two frozen columns with 
//	scrolling in both directions
// It has a tooltip on the Col3 header. 
?>
<p> This is a more complex table with locked header, left and right columns. Its size is contrained by the containing &lt;div&gt; so that it needs 
scrolling to view the entire content. The containing &lt;div&gt; has a 'solid-green' border and the table has an orange border so that it is 
clear as to what is what.</p>
<p>The single header and the two leftmost and two rightmose columns are locked from scrolling- they have the background colours of 'purple', 'blue' 
and 'brown' respecively whereas the intersection corners are coloured 'DarkSlateGrey' and 'pink'</p>
<p>It can be seen when scrolling that the intersection of fixed header and columns never moves and that the rest of the fixed headers and 
columns stay visible, but stay aligned with the associated rows or columns of data.</p> 
<p>Hover over the 'Col3' label to see the personalised tooltip. Tooltipa can be set for any cell in the table- see the green "explicabo'
on the fourth row of 'Col 8' which was added as an array rather just a text value, to include the style and tooltip attributes.</p>
<p>CSS is also added to set the heightat 100% to fill the containing div, the font size and the border. More specific CSS is aet to add padding to 
the header and body cells.</p>  
<?php

$T3 = new haloTable([
	"{border: 7px solid orange ; 
		height: 100% ; 
		font-family: free-sans ; 
		font-size: 1.2em ;}", 
	"td {padding: 10px;}", 
	"th {padding: 10px;}" ]) ;
$T3->setHeadLock(1) ;
$T3->setColLock(2) ;
$T3->setRightColLock(2) ;
$T3->setHeaderColor('#FFF') ;
$T3->setHeaderBackground('purple') ;
$T3->setColLockColor('yellow') ;
$T3->setColLockBackground('blue') ;
$T3->setRightColLockBackground('brown') ;
$T3->setCornerBackground('DarkSlateGrey') ;
$T3->setRightCornerBackground('Pink') ;
$T3->setEvenRowBackground('#C0C0C0') ;
$T3->setTooltipStyle('background: PapayaWhip; border: 2px solid Olive;') ;
$T3->SetVScroll(1) ;
$T3->SetHScroll(1) ;
$T3->addHeaderCell("Col 1") ;
$T3->addHeaderCell("Col 2") ;
$T3->addHeaderCell(array("text"=>"Col 3", "tooltip"=>"This is the tooltip for the Col3 header.<br> It could provide further information to explain<br> the meaning of this column")) ;
for ($i=4; $i<31; $i++)
	$T3->addHeaderCell("Col {$i}") ;
$T3->endrow() ;
$T3->addBody($matrix) ;

// Use a DIV to restrict the table (set 100% above)
echo "\n\n<div style='max-width:90% !important; margin: 0 auto ; height: 320px !important; border: 12px solid green ; '>\n";
$T3->renderTable() ;
echo "\n\n</div>\n" ;
?>
</html>
