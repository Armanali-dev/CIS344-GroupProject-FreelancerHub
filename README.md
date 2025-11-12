# FreelancerHub

FreelancerHub is a minimal freelance job platform built using PHP, MySQL, VS Code, and XAMPP. The system allows clients to post jobs and freelancers to place bids on those jobs. Clients can then review and accept bids, while freelancers can track the status of their submissions.

# Features
- User registration and login system
- Two user roles: Client and Freelancer
- Clients can post new jobs
- Freelancers can view available jobs and place bids
- Clients can view and accept freelancer bids
- Bid status updates automatically
- Clean navigation 

# Technologies Used
- PHP (backend scripting)
- MySQL (database)
- HTML/CSS (frontend structure)
- XAMPP (local server setup)
- VS Code (code editor)

# Database Structure
The system uses three main tables:
- users — stores login credentials and user roles
- jobs — stores job listings created by clients
- bids — stores freelancer bids and status updates

SQL joins are used throughout the project to efficiently retrieve related data between these tables.

# Setup Instructions
1. Copy the `freelancerhub` folder to your `C:\xampp\htdocs` directory.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open `phpMyAdmin` and create a new database named `freelancerhub`.
4. Import the SQL file.
5. Run the project by visiting:  
   http://localhost/freelancerhub/
6. Log in or register as either a client or Freelancer to start using the system.

# Default Accounts
- Client: client1@mail.com / Pass: 12345  
- Freelancer: freelancer1@mail.com / Pass: 12345  

By: Syed Azim 
        & 
    Syed Ali
