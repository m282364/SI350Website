# SI350Website
Group project

>>>Purpose:
The purpose of our website is to serve as a user-friendly online restaurant platform where customers can explore our menu and reservations from anywhere, as well as build a loyalty membership to track spending and accumulate points for reward. 

>>>Team:
Melania Gonzalez, Gabrielle Fortner, and Amanda Ballard. 

>>>Data Format
-CSV for menu items 
-Images are contained in their own folder

>>>Test Access:
-User: admin
-Password: Admin1 

-User: dog
-Password: Hi1

>>>Known limitations:
-The host has to manually go in to update points for the loyalty program. Points do not populate on their own after purchases. 

>>>Generative AI Usage: 
-Used Gemini for debugging across all pages and to fix continuity issues. 

>>>Functionalities: 
>>>Reservations
-If you are not logged in, you will be prompted to make a reservation. 
-While logged in, your name will automatically populate under the registration name. 
-Upon successful completion of a reservation, the user will be awarded 25 points, which will automatically populate in their profile. The admin can save these points on their end. 

>>>Menu 
-The menu is based on a search bar
-Structure is similar to the course offering lab that we did. 
-Search bar populates menu items based on key words. 
-Function addRowToSelectedTable and the onclick function allow a user to save liked menu items.  

>>>Rewards 
-User gets 25 points by making reservations. 
-When logged in, the host approves and adds points. 
-In the future, we would like to add points for spending amounts. However, the current system is based on planned points. 

>>>Nav Bar
-Changes based on conditionals (logged in/out). 
