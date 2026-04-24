 
        $(document).ready(function () { 
            $("#reg_btn").submit(function(event) {
                event.preventDefault();

                // const form = document.my_form;
                // var first_name = document.getElementById("first_name").value;
                // var last_name = document.getElementById("last_name").value;
                // var user_name = document.getElementById("user_name").value;
                // var email_address = document.getElementById("email_address").value;
                // var pwd = document.getElementById("pwd").value;

                // Form validation
                var error = false;
                $("#error").empty(); // Clear previous error messages

                // Validate first name
                var first_name = $("#first_name").val().trim();
                if(first_name === "") {
                    $("#first_name_check").append("<div>First name is required</div>");
                    error = true;
                } else if(!isValidName(first_name)) {
                    $("#first_name_check").append("<div>Invalid first name</div>");
                    error = true;
                }

                // Validate last name
                var last_name = $("#last_name").val().trim();
                if(last_name === "") {
                    $("#last_name_check").append("<div>Last name is required</div>");
                    error = true;
                } else if(!isValidName(last_name)) {
                    $("#last_name_check").append("<div>Invalid last name</div>");
                    error = true;
                }

                // Validate email address
                var email_address = $("#email_address").val().trim();
                if(email_address === "") {
                    $("#email_address_check").append("<div>Email address is required</div>");
                    error = true;
                } else if(!isValidEmail(email_address)) {
                    $("#email_address_check").append("<div>Invalid email address</div>");
                    error = true;
                }

                // Validate username
                var user_name = $("#user_name").val().trim();
                if(user_name === "") {
                    $("#user_name_check").append("<div>Username is required</div>");
                    error = true;
                } else if(!isValidUsername(user_name)) {
                    $("#user_name_check").append("<div>Invalid username</div>");
                    error = true;
                }

                // Validate password
                var pwd = $("#pwd").val();
                if(pwd === "") {
                    $("#pwd_check").append("<div>Password is required</div>");
                    error = true;
                } else if(pwd.length < 6) {
                    $("#pwd_check").append("<div>Password must be at least 6 characters long</div>");
                    error = true;
                }

                // Validate confirm password
                var confirm_pwd = $("#confirm_pwd").val();
                if(confirm_pwd === "") {
                    $("#confirm_pwd_check").append("<div>Confirm password is required</div>");
                    error = true;
                } else if(confirm_pwd !== password) {
                    $("#confirm_pwd_check").append("<div>Passwords do not match</div>");
                    error = true;
                }

                // If there are validation errors, exit
                if(error) {
                    alert(error);
                    return false;
                } else {
                    alert("hey, it is executing ajax");
                    //AJAX submit
                    $.ajax({
                        type: "POST",
                        url: "./registerDataInsert.php",
                        data: {first_name:first_name, last_name:last_name, user_name:user_name, email_address:email_address, pwd:pwd},
                        beforeSend: function() {
                            //$("#error").attr("aria-hidden", "true");
                            $("#reg_btn").html("<span class='bi bi-arrow-repeat'></span>   loading...");
                        },
                        success: function(response) {
                            if(response == "registered") {
                                //document.getElementById("#error").style.color = "green";
                                // $("#registerModal").fadeOut();
                                document.getElementById("#reg_form").replaceWith("<div class='alert alert-success'>You are successfully registered</div>");
                                setTimeout(() => {
                                    document.getElementById("#registerModal").style.opacity = "0";
                                    document.getElementById("#registerModal").style.display = "none";
                                }, 3000);
                            }
                            else if(response == 1) {
                                $("#error").text("Account already exists!");
                            }
                            else{
                                $("#error").text("Something Went Wrong!");
                            }
                        }
                    });
                }
            });
        });

        // Function to validate email address
        function isValidEmail(email) {
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailPattern.test(email);
        }

        // Function to validate username
        function isValidUsername(username) {
            var usernamePattern = /^[a-zA-Z0-9]+$/;
            return usernamePattern.test(username);
        }

        // Function to validate username
        function isValidName(name) {
            var namePattern = /^[a-zA-Z]+$/;
            return namePattern.test(name);
        }