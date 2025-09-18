<!DOCTYPE html>
<head>
    <title>Student Registration</title>
</head>
<body>
    <h2>Register Here</h2>
    <form action="save_students.php" method="POST" >
        Fullname: <input type="text" name="full_name" Required > <br><br>
        Email: <input type="email" name="email" Required > <br><br>
        Phone: <input type="tel" name="phone" Required> <br><br>
        Gender:
        <input type="radio"  name="gender" value= "Male" Required>Male
        <input type="radio"  name="gender" value= "Female" Required>Female
        <input type="radio"  name="gender" value= "Others" Required>Others <br><br>
        Courses:
        <select name="course"> 
            <option value="Computer Studies">Computer Studies</option>
            <option value="Beuty and Therapy">Beuty and Therapy</option>
            <option value="Mechanical Engineering">Mechanical Engineering</option>
            <option value="Aviation">Aviation</option>
            
        </select><br><br>
        Date Of Birth: <input type="date" name="dob" Required><br><br>
        Address: <textarea name="address" Required></textarea><br><br>
        <input type="submit" value="Register">
    </form>
    
</body>
</html>