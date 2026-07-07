# HALOTable
Scrollable table with fixed headers and columns
## Origins
The HALO scrollable table class had it's origins in the need to display a league table
with the competitors details at the left and the standings on the right with events scrollable 
between the extremes.
## What it is
It is a PHP class that allows building up an HTML table thta can optionally have frozen 
headers, left and right columns. Text and backgroune colours of the different sections
can be set and tooltips and links can be included with any cell.
In addition CSS can be added overall, by specific selectors or at a cell level.
## The constructor 

The constructor is _haloTable_ and it has a single parameter which may contain additional
CSS. This may be either as text or as an array of texts. The text(s) will be added to the 
table's CSS preceded by the unique table id, 
Each text should have the required css enclosed in braces and optionally preceded by a 
sub-selector such as 'tr'.
## Methods to configure the table's appearance 
### setHeadLock(headlock)
Set the number of locked header rows, initially zero and default one if called.
### setColLock (collock)
Set the number of locked left columns, initially zero and default one if called.
### setRightColLock (rightcollock)
Set the number of locked right columns, initially zero and default one if called.
### setBodyColor(bodycolor)
Set the body text colour, default black
### setBodyBackground(bodybg)
Set the body background colour, default white
### setHeaderColor(headcolo)
Set the header text colour, default black if called but otherwise the sane colour as the body text.
### setHeaderBackground(headbg)
Set the header background colour, default white if called but otherwise the same colour as the body background.
### setColLockColor(collockcolor)
Set the text colour of locked left columns, default black if called otherwise the same colour as the body text.
### setColLockBackground(collockbg')
Set the background colour of locked left columns, default white if called otherwise the same colour as the body background.
### setRightColLockColor($collockcolor)
Set the text colour of locked right columns, default black if called otherwise the same colour as the 
left locked columns or the body text.
### setRightColLockBackground(rightcollockbg)
Set the background colour of locked right columns, default white if called otherwise the same colour as the 
	left locked columns background or the body background.
### setCornerColor(cornercolor)
Set the text colour of the top left corner (intersection of locked header and locked left columns), default black if called 
otherwise the same colour as the header text.
### setCornerBackground($cornerbg)
Set the background colour of the top left corner (intersection of locked header and locked left columns), default white if 
called otherwise the same colour as the header background.
### setRightCornerColor($rcornercolor)
Set the text colour of the top right corner (intersection of locked header and locked right columns), default black if 
called otherwise the same colour as the header text.
### setRightCornerBackground(rcornerbg)
Set the background colour of the top right corner (intersection of locked header and locked right columns), default white if 
called otherwise the same colour as the header background.
### setEvenRowBackground(evenbg)
Set the background colour of even numbered rows
### setOddRowBackground(oddbg)
Set the background colour of odd numbered rows
### setLinkBase(linkbase)
Set the base URL to proceed any link information associated with a table cell, default blank.
### setTooltipStyle(ttstyle) 
Set style information to be associated with tooltips
### setHScroll() 
Enable horizontal scrolling
### setVScroll() 
Enable vertical scrolling
## Methods to add data to the table
### Cell data format
The cell data provided may be either a simple text string or an associative array which **must** contain a "text" 
entry with the text to be added. 
Other entries are:

+ tooltip - text string to be popped up when the cell is hovered. It can be multi line by including ```<br```
+ style - css information specific to the cell, e.g. "color:green;"
+ link - the URL of another web page. This may be prepended by the base URL, see above 
+ target - qualifies a link with the destination, e.g. ```'_blank'``` for a new tab in the browser.
+ colspan - allows a cell to be defined to span the following cell(s)
  
### addHeaderCell(celldata, lastinrow=0)
Add a single cell to the table header. The cell may be marked as the end of the row,	
### addHeaderRow($array)
Add a complete header row by passing an array of cell data. 
### addHeader($headerarray)
Add the entire set of header rows by passing an array of arrays of cell data. 
### addCell($text, $lastinrow=0)
Add a single cell to the table body. The cell may be marked as the end of the row,	
### addRow($rowarray)
Add a complete body  row by passing an array of cell data. 
### addBody($bodyarray)
Add the entire body rows by passing an array of arrays of cell data. 
### endRow()
Mark the previous added cell as the and of a row.
    
