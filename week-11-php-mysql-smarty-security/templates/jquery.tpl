{literal} 
<script language="javascript">
	$(document).ready(function(){
	$( "#exploader" ).hide(); 
	$(".draggable_list" ).click(function(){
	 $("#pics_container").fadeOut();
	var src=$(this).attr("src");
		$("#exploader" ).html("<img src='"+src+"' id='expld_img' style='height:300px'>");
		$("#exploader" ).slideDown(1000,function(){
		$("#exploader").css("padding-bottom","20"); 
		});		 
	});	
	
		$("#exploader").click(function(){			
		$("#exploader").effect("explode",1000,function(){ //създава илюзия за експлозия на снимката
				  var src=$("#expld_img").attr("src");				  
				  if (src=='') {
				  $("#pics_container").html("");
				  } else {
					$("#pics_container").load("explode.php?src="+src,	
						function() {
							$("#pics_container").fadeIn(2000);
							$("#pics_container").css("padding-bottom","100"); 						
							$( ".draggable" ).draggable();				
						});	
				}
		});
	})
	
	$(function() {			
		$( ".draggable_list" ).draggable(); //всички елементи от клас draggable могат да бъдат влачени и пускани с мишката			
	});	
	});	

</script>

{/literal}