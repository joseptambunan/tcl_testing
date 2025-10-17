<script type="text/javascript">
    var api_key = localStorage.getItem("token"); 
	$(document).ready(function(){
		getUser();
	});

	function getUser(){
		var request = $.ajax({
			url : "/api/profile",
            type : "get",
            dataType : "json",
            headers : {
                'X-CSRF-Token' : $("#_token").val(),
                'Authorization' : "Bearer " + api_key
            }
		});

		request.done(function(response){
			if ( response.status == 200 ){
                var htmlSidebar = "";
                $.each(response.data.detail.modules, function(i, item){

                    htmlSidebar += "<li>";
                    htmlSidebar += "<a href='/" + item.privilege.modules.name.toLowerCase().replace(" ","_") +"' class='waves-effect'>";
                    htmlSidebar += "<i class='dripicons-calendar'></i>";
                    htmlSidebar += "<span>" + item.privilege.modules.name +"</span>";
                    htmlSidebar += "</a></li>";
                    
                });

                htmlSidebar += "<li>";
                htmlSidebar += "<a href='#' class='waves-effect' onclick='logoutData()'>";
                htmlSidebar += "<i class='dripicons-calendar'></i>";
                htmlSidebar += "<span>Logout</span>";
                htmlSidebar += "</a></li>";
                $("#side-menu").html(htmlSidebar);
                $("#label-data").text(response.data.detail.fullname);
            }
		});

		request.fail(function(data, textStatus, xhr) {
            window.location.href = "/login";
            localStorage.removeItem('token');
        });
	}

	function logoutData(){
        var request = $.ajax({
            url : "/api/logout",
            dataType : "json",
            type : "post",
            contentType: "application/json",
            headers : {
                "X-CSRF-Token" : $("#_token").val(),
                'Authorization' : "Bearer " + api_key
            }
        });

        request.done(function(response){
            if ( response.status == 200 ){
                localStorage.removeItem('token');
                window.location.href = "/login";
            }
        });
    }
</script>