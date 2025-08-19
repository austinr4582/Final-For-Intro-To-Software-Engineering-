(replace XX with your group number - I completed steps 1 thru 3 for you.  You need to complete Step 4)

Developer Instructions  - after the Auto-deploy setup instructions below are competed

Clone the repository onto your local machine
Work in your branch
Use the instructions in QuickPushToStage to try your changes on the server http://159.89.189.19:xx88/studentX/  where studentX is your branch name
If your code works, check changes into your branch (which will sync the GitHub repository on the the staging server still at http://159.89.189.19:xx88/studentX/ )
Test the staging of your branch - http://159.89.189.19:xx88/studentX/ 
When you are confident it works - Merge main into your Branch
Test the staging of your branch again to make sure conflicts are properly resolved - http://159.89.189.19:xx88/studentX/ 
When you are confident it works - Merge your branch into main - if conflicts, need to merge main to your branch again
Test the production server - http://159.89.189.19:xx80
Revert your changes if you broke production and try again


Setup Instructions for Auto-deploy

Step 1. Create ssh keys for login to the server to be used by GitHub

ssh as your adminXX user to the digital ocean server:
ssh adminXX@159.89.189.19
 use your given linux password

and do the following:
 To create the key (although I don't think the comment matters)
 ssh-keygen -C"adminXX@159.89.189.19"

 Use the defaults and no password.

To confirm the key 
ssh-keygen -l
 
To authorize the key
ssh-copy-id adminXX@159.89.189.19

Then, make note of where the rsa key was created.
 
To test the key
ssh adminXX@159.89.189.19
 
Step 2. Create a GitHub secret in your repository with the private SSH key
Download the private key using WinSCP with the default encoding.
Go to your repository
Select Settings
Select Secret and Variables
Select Actions
Click on New repository secret
Name is SSH_KEY
Copy/paste into your GitHub Secret
 
Step 3. Update your a GitHub actions to change XX to your group number
.github/workflows/pushToServer.yml

USER to your adminXX
GROUP to groupXX/production

Step 4. Create your individual staging directories for each team member
ssh as your adminXX user to the digital ocean server:
ssh adminXX@159.89.189.19
 use your given linux password

Create your personal directory on the staging server
cd \var\www\html\groupXX\stage
mkdir YourBranchName

Where YourBranchName is the name you uniquely choose in your group

Create your personal script to push your changes to the staging server
Copy .github/workflows/pushToStageServer.yml to .github/workflows/pushToYourBranchName.yml
 
Update the pushToYourBranchName.yml
- everywhere it says studentX change it to YourBranchName

Create the branch YourBranchName

Repeat Step 4 for everyone on your team




