<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STATE CITY AREA</title>
</head>
<body>
    <style>
        #tables {
            display: flex;           
            justify-content: space-between;
            gap: 30px;                 
            margin: 20px;
        }
    </style>
    <div id="tables">
        <div id="table1"></div>
        <div id="table2"></div>
        <div id="table3"></div>
    </div>
    <div id="error"></div>
    <div id="error_city"></div>

    
    <script>
        let state={
            "Andhra Pradesh":{"Kakinada":[]},
            "Telangana":{},
            "Kerala":{},
            "Tamilnadu":{}
            };
        


        let container=document.getElementById("table1");
        let input=document.createElement("input");
        input.type="text";
        input.placeholder="Enter State Name : ";
        let state_name=document.createTextNode("State Name : ");
        let state_heading=document.createElement("h1");
        state_heading.innerText="States";
        container.appendChild(state_heading);
        container.appendChild(state_name);
        container.appendChild(input);
        let state_button=document.createElement("button");
        state_button.innerText="Submit";
        state_button.onclick=function(){
            let state_name=input.value.trim();
            if(!state[state_name] && state_name.length>0)
            {
                state[state_name]={};
                input.value="";
                
                scroll_up();
                state_table();
                error.innerHTML="";

            }
            else{
                let error=document.getElementById("error");
                let html="<h4> Please Enter valid input </h4>";
                error.innerHTML=html;
                
            }
            
            


        }

        container.appendChild(document.createElement("br"));
        container.appendChild(document.createElement("br"));
        container.appendChild(state_button);
        container.appendChild(document.createElement("br"));
        container.appendChild(document.createElement("br"));
        
        function state_table()
        {
            let oldTable=document.getElementById("stateTable");
            if (oldTable) 
                oldTable.remove();
            let stateTable=document.createElement("div");
            stateTable.id="stateTable";
            let html="<table border='2'   ><tr><th>S.No</th><th>State</th></tr>";
            let i=1;
            for(const st in state)
            {
                html+="<tr><td>"+ i++ +"</td><td>"+ st +"</td></tr>";
            }
            html+="</table>";
            stateTable.innerHTML=html;
            container.appendChild(stateTable);
            

        }

        let container2=document.getElementById("table2");
        let state_select=document.createElement("select");
        

        function scroll_up(){
            state_select.innerHTML="";
            area_select.innerHTML="";

            let defaultOption=document.createElement("option");
            defaultOption.value="";
            defaultOption.text="Select State";
            defaultOption.disabled=true;
            defaultOption.selected=true;
            

            let defaultOption2=defaultOption.cloneNode(true);

            state_select.appendChild(defaultOption);
            area_select.appendChild(defaultOption2);

            for(const key in state)
            {
                let option=document.createElement("option");
                option.value=key;
                option.text=key;
                state_select.appendChild(option);

                let option2=document.createElement("option");
                option2.value=key;
                option2.text=key;
                area_select.appendChild(option2);
            }
            state_select.value="";
            area_select.value = "";

        }
        
        let city_input=document.createElement("input");
        city_input.type="text";
        city_input.placeholder="Enter City: ";
        let city_text=document.createTextNode("City : ");
        
        let city_button=document.createElement("button");
       
        city_button.innerText="Submit City";

        
            city_button.onclick=function(){
                 let state_value=state_select.value;
                 let city_value=city_input.value.trim();
                 if (!state_value) {
                    alert("Select State");
                    return;
                }

                if(!state[state_value][city_value]){
                    state[state_value][city_value]=[];
                    city_input.value=""; 
                    city_table();
            
                }
                else{
                    let error=document.getElementById("error_city");
                    let html="<h4> Please Enter valid City input </h4>";
                    error.innerHTML=html;

                }
                state_select.value="";

            }
            
        
        let city_heading=document.createElement("h1");
        city_heading.innerText="Cities";
        container2.appendChild(city_heading);
        container2.appendChild(state_select);
        container2.appendChild(document.createElement("br"));
        container2.appendChild(document.createElement("br"));
        container2.appendChild(city_text);
        container2.appendChild(city_input);
        container2.appendChild(document.createElement("br"));
        container2.appendChild(document.createElement("br"));
        container2.appendChild(city_button);

        function city_table(){
            let cityTable=document.createElement("div");
            cityTable.id="cityTable";

            let oldTable=document.getElementById("cityTable");
            if(oldTable)
            {
                oldTable.remove();
            }
            
            let html="<table border='2'><tr><th>S.No</th><th>State</th><th>City</th></tr>";
            let i=1;
            for(const st in state)
            {
                let check=false;
                for(const city in state[st] )
                {
                    html+="<tr><td>"+i++ +"</td><td>"+st +"</td><td>"+city +"</td></tr>";
                    check=true;
                    
                }
                if(!check)
                {
                    html+="<tr><td>"+i++ +"</td><td>"+st +"</td><td>Don't have cities</td></tr>";
                }
            }
            cityTable.innerHTML=html;  
            container2.appendChild(cityTable);
        }


            let container3=document.getElementById("table3");
            let area_input=document.createElement("input");
            area_input.id="area_input";
            area_input.placeholder="Enter area";


            let area_select=document.createElement("select");
            area_select.id="area_select";
            let area_defaultOption=document.createElement("option");
            area_defaultOption.value = ""; 
            area_defaultOption.innerText="Select State";
            //area_defaultOption.disabled=true;
            area_defaultOption.selected=true;
            area_select.appendChild(area_defaultOption);
            for(const st in state)
            {
                let area_option=document.createElement("option");
                area_option.value=st;
                area_option.innerText=st;
                area_select.appendChild(area_option);
            }
            
            let area_city_select=document.createElement("select");
            area_city_select.id="city_select";


            area_select.addEventListener("change", function(){
                let selectedState=this.value;

                area_city_select.innerHTML="";

                let area_city_defaultCity=document.createElement("option");
                area_city_defaultCity.text="Select your city";
                area_city_defaultCity.disabled=true;
                area_city_defaultCity.selected=true;
                area_city_select.appendChild(area_city_defaultCity);
                let cities = state[selectedState];
                if (Object.keys(cities).length === 0) 
                    {
                        let opt = document.createElement("option");
                        opt.text = "No Cities";
                        area_city_select.appendChild(opt);
                        return;
                    }
                for (const city in cities) 
                {
                    let area_option = document.createElement("option");
                    area_option.value = city;
                    area_option.text = city;
                    area_city_select.appendChild(area_option);
                }

            });
            let area_button=document.createElement("button");
            area_button.id="area_button";
            area_button.innerText="Submit Area";
            area_button.onclick=function(){
                let selectedState=area_select.value;
                let selectedCity=area_city_select.value;
                let selectedArea=area_input.value.trim();

                
                area_error.innerHTML="";
                if (!selectedState) {
                    alert("Select State");
                    return;
                }

                if (selectedCity === "Select your city" || selectedCity === "No Cities") {
                    alert("Select valid city");
                    return;
                }
                if(selectedArea.length>0 && state[selectedState][selectedCity])
                {
                    state[selectedState][selectedCity].push(selectedArea);
                    area_input.value="";
                    area_select.value="";
                    area_city_select.value="";
                    area_city_select.innerHTML = "";
                    let defaultCity = document.createElement("option");
                    defaultCity.value = "";
                    defaultCity.text = "Select your city";
                    defaultCity.disabled = true;
                    defaultCity.selected = true;
                    area_city_select.appendChild(defaultCity);
                    area_error.innerHTML="";

                    area_table();

                }
                else{
                   
                    area_error.innerHTML="<h4>Please enter valid AREA inputs</h4>";
                }
                console.log(selectedCity);
                console.log(state);


            }

            function area_table(){
                let area_table=document.createElement("div");
                area_table.id="area_table";
                let oldTable=document.getElementById("area_table");
                if(oldTable)
                {
                    oldTable.remove();
                    return;
                }
                let html="<table border='2'><tr><th>S.No</th><th>State</th><th>City</th><th>Area</th></tr>";
                let i=1;
                for(const st in state)
                {
                    let ct_check=false;
                    let ar_check=false;
                    for(const ct in state[st])
                    {
                        ct_check=true;
                        for(const area of state[st][ct])
                        {
                            html+="<tr><td>"+ i++ +"</td><td>"+ st +"</td><td>"+ct+"</td><td>"+ area +"</td></tr>";
                            ar_check=true;
                        }
                        if(!ar_check)
                        {
                            html+="<tr><td>"+ i++ +"</td><td>"+ st +"</td><td>"+ct+"</td><td>No Areas</td></tr>";
                        }
                    }
                    if(!ct_check)
                    {
                        html+="<tr><td>"+ i++ +"</td><td>"+ st +"</td><td> NO Cities</td><td>No areas</td></tr>";
                    }
                }
                html+="</table>"
                area_table.innerHTML=html;
                container3.appendChild(area_table);


            }



            let area_heading=document.createElement("h1");
            area_heading.innerText="Areas";
            let area_text=document.createTextNode("Areas : ");
            container3.appendChild(area_heading);
            
            container3.appendChild(document.createElement("br"));
            container3.appendChild(area_select);
            container3.appendChild(document.createElement("br"));
            container3.appendChild(document.createElement("br"));
            container3.appendChild(area_city_select);
            
            container3.appendChild(document.createElement("br"));
            container3.appendChild(document.createElement("br"));
            container3.appendChild(area_text);
            container3.appendChild(area_input);
            
            container3.appendChild(document.createElement("br"));
            container3.appendChild(document.createElement("br"));
            container3.appendChild(area_button);
            let area_error = document.createElement("div");
            area_error.id = "area_error";
            container3.appendChild(area_error);

            


        console.log(state);
        scroll_up()       
        
    </script>
    
</body>
</html>