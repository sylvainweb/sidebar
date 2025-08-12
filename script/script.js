    

    const body = document.querySelector("body"),
        sidebar = body.querySelector(".sidebar"),
        toggleBtn = body.querySelector(".toggleBtn"),
        moveButton = body.querySelector(".moveButton");

        toggleBtn.addEventListener("click", () =>{
            sidebar.classList.toggle("toggleCloseBtn");
        });

        
        moveButton.addEventListener("click", () =>{
            moveButton.classList.toggle("openBtn");
            moveButton.classList.toggle("closeBtn");
        });



    /* Old version using only arrow icone to drop down menu */
    /*
    let arrow = document.querySelectorAll(".arrow");
        
    for (var i = 0; i < arrow.length; i++) {
        arrow[i].addEventListener("click", (e)=>{
            let arrowParent = e.target.parentElement.parentElement;
            //console.log(arrowParent);
            arrowParent.classList.toggle("showMenu");
        });
    }*/
    /* Old version using only arrow icone to drop down menu */



    
    let arrow = document.querySelectorAll(".icon-link");
        
    for (var i = 0; i < arrow.length; i++) {
        arrow[i].addEventListener("click", (e)=>{
            let arrowParent = e.target.parentElement.parentElement;
            //console.log(arrowParent);
            arrowParent.classList.toggle("showMenu");
        });
    }
    
    

    
    jQuery().ready(function(){
          
        /** Open and Close Side Bar */
        $(".moveButton.openBtn .toggleBtn").click(function(){
            $(".moveButton.openBtn .toggleBtn").css({
                "margin-left": "200px",
            }); 
            $(".moveButton.closeBtn .toggleBtn").css({
                "margin-left": "0px",
            });              
        });
        /** End Open and Close Side Bar */
          



        $(".sidebar-menu-1").click(function(){
            $(".sub-menu-1").toggle({
                "display": "block",
            }, 1000);
            $(".sidebar-menu-1 .arrow i").css({
                "transform": "rotate(180deg)",
            }, 1000);              
        });
          
        $(".sidebar-menu-2").click(function(){
            $(".sub-menu-2").toggle({
                "display": "block",
            }, 1000);            
        });
          
        $(".sidebar-menu-3").click(function(){
            $(".sub-menu-3").toggle({
                "display": "block",
            }, 1000);            
        });
          
        $(".sidebar-menu-4").click(function(){
            $(".sub-menu-4").toggle({
                "display": "block",
            }, 1000);            
        });
          
        $(".sidebar-menu-5").click(function(){
            $(".sub-menu-5").toggle({
                "display": "block",
            }, 1000);            
        });
          
        $(".sidebar-menu-6").click(function(){
            $(".sub-menu-6").toggle({
                "display": "block",
            }, 1000);            
        }); 
          
        $(".sidebar-menu-7").click(function(){
            $(".sub-menu-7").toggle({
                "display": "block",
            }, 1000);            
        }); 
          
        $(".sidebar-menu-8").click(function(){
            $(".sub-menu-8").toggle({
                "display": "block",
            }, 1000);            
        }); 
          
        $(".sidebar-menu-9").click(function(){
            $(".sub-menu-9").toggle({
                "display": "block",
            }, 1000);            
        }); 
          
        $(".sidebar-menu-10").click(function(){
            $(".sub-menu-10").toggle({
                "display": "block",
            }, 1000);            
        });    
    
    });
    




/*
jQuery().ready(function(){
      
    $(".sidebar-header .fa-angle-left").click(function(){
        
        $(".sidebar-title").show(1000);
        $(".sidebar").animate({
            "width": "260px",
        }, 1000);
        $(".sidebar-header .fa-angle-left").css({
            "right": "-25px",
        }, 1000);

        $(".sidebar-profile").animate({
            "width": "260px",
        }, 1000);
        $(".sidebar-profile .full-name, .sidebar-profile .job").css({
            "display": "run-in",
        }, 1000);

        
    });    

});


*/