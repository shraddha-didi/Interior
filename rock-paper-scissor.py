# Rock Paper Scissor Game 
# user input -> check condition -> print win/lose statement

import random
choice_list = ["Rock", "Paper", "Scissor"]
user_choice = input("enter user choice: Rock, Paper, Scissor:")
comp_choice = random.choice(choice_list)
print(f"User choice is {user_choice} \nComputer choice is {comp_choice}")
if user_choice == comp_choice:
    print("Both entered same choice: Match Tie.")

elif comp_choice == "Rock":
    if user_choice == "Scissor":
        print("Computer Win.")
    else:
        print("You Win.")

elif comp_choice == "Paper":
    if user_choice == "Scissor":
        print("You Win.")
    else:
        print("Computer Win.")

elif comp_choice == "Scissor":
    if user_choice == "Paper":
        print("Computer Win.")
    else:
        print("You Win.")

elif user_choice == "Rock":
    if comp_choice == "Paper":
        print("Computer Win")
    else:
        print("You Win")
elif user_choice == "Paper":
    if comp_choice == "Scissor":
        print("Computer Win")
    else:
        print("You Win")
elif user_choice == "Scissor":
    if comp_choice == "Paper":
        print("You Win")
    else:
        print("Computer Win")
