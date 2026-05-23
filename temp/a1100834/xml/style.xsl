<?xml version="1.0" encoding="ISO-8859-1"?>
<!DOCTYPE catalog [
<!ENTITY dollar "$">
<!ENTITY nbsp "&#160;" >
<!ENTITY copy "©">
]>

<html xsl:version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform" xmlns="http://www.w3.org/1999/xhtml">
  <head>
	<title>Our Products</title>
	<link rel="stylesheet" type="text/css" href="../main.css" />
  </head>
  
<body>

<table id="header">
<tr class="headerContent">
<td   rowspan="2" colspan="3"><a href="index.html"><img id="banner" class="image" alt="banner" src="../img/startrekonline_banner.jpg" width="260 px" height="66 px" /></a></td><td><em>Doctor: i'm a doctor not a..</em></td><td colspan="3"></td>
</tr>
<tr class="headerContent">
<td></td><td><a href="map.html">Site Map</a></td><td colspan="3"><form action="#"> <label for="search">Search</label><input id="search" name="search" type="text"/><input type="submit" value="Search"/></form></td>
</tr>

<tr class="headerContent" style="background-image: url('img/menuGradiant.jpg'); border-top:3px solid #000000;">
<td></td>	
<td class="mnuItem"><a href="../index.html">Home</a></td>  
<td class="mnuItem"><a href="../about.html">About Us</a></td>  
<td class="mnuItem"><a href="../staff.html">Staff</a></td>  
<td class="mnuItem"><a href="../shop.html">Shop</a></td>  
<td class="mnuItem"><a href="../contact.html">Contact us</a></td>
<td></td>
</tr>
</table>
<div id="bodyContent">

  <h1>Our Products</h1>
    <xsl:for-each select="catalog/product">
      <div style="background-color:teal;color:white;padding:4px">
        <span style="font-weight:bold"><xsl:value-of select="name"/></span> - <xsl:value-of select="price"/>
      </div>
      <div style="margin-left:20px;margin-bottom:1em;font-size:10pt">
        <xsl:value-of select="description"/>
      
		<p style="font-style:italic">Catagory: <strong><xsl:value-of select="catagory"/></strong></p> 
       <p>If you have any querys please contact the product manager for this product: <br/><strong><xsl:value-of select="product_manager/fname"/>&nbsp;<xsl:value-of select="product_manager/lname"/></strong> on <xsl:value-of select="product_manager/contact_details/phone"/> or by email: <xsl:value-of select="product_manager/contact_details/email"/></p>
      </div>
    </xsl:for-each>


</div>
<div id="foot">
<p>All content copyright &copy; 2011 their respective owners</p>

<a href="../admin/login.html">Login</a>
</div> 
</body>

</html>
