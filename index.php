<?php 
    
    $developer = [
        [
        "name" => "Aminul Islam",
        "phone" => "01744667788",
        "profession" => "Web Developer",
        "address" => "Mirpur",
        "gender" => "Male",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSbQg_ISwwljpWFF9kNu8aifEqQYq5v634HhA&s"
        ],
        [
        "name" => "Nahin Sokar",
        "phone" => "01744667789",
        "profession" => "Apps Developer",
        "address" => "Banani",
        "gender" => "Male",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1B8WtLVv8DSzWH4lFG0MD4GY_Og2byyJGgg&s"
        ],
        [
        "name" => "Foyza Akter",
        "phone" => "01744667799",
        "profession" => "PHP Developer",
        "address" => "Uttara",
        "gender" => "Female",
        "image" => "https://www.lascruces.org/wp-content/uploads/2017/02/team_member_02-540x540.jpg"
    ]
    ];
        
?>












<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team member</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }
        .team{
            width: 100%;
            padding: 50px 0;
            background: #f2f2f2;
        }
        .container{
            width: 80%;
            margin:  0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .team_member{
            background: #fff;
            padding: 30px;
            margin: 15px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }   
        .team_member img{
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 15px;
        }
        .team_member h3{
            margin-bottom: 10px;
            font-size: 22px;
            color: #333;
        }
        .team_member p{
            margin: 5px 0;
            color: #777;
        }
    </style>
</head>
<body>
<!-- dynamic team section -->
    <div class="team">
        <div class="container">
            <?php foreach($developer as $dev):?>
                <div class="team_member">
                    <img src="<?php echo $dev['image'];?>" alt="Profile Picture">
                    <h3><?php echo $dev['name'];?></h3>
                    <p><?php echo $dev['phone'];?></p>
                    <p><?php echo $dev['profession'];?></p>
                    <p><?php echo $dev['address'];?></p>
                    <p><?php echo $dev['gender'];?></p>
                </div>
            <?php endforeach;?>
        </div>
    </div>
</body>
</html>