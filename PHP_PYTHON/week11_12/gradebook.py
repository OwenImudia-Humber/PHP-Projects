def list_students(gradebook):
    sorted_students = sorted(gradebook, key=str.lower)
    for number, student in enumerate(sorted_students, start=1):
        print(f"{number}. {student}: {gradebook[student]}")


def add_student(gradebook):
    name = input("Enter Student Name: ")
    if name in gradebook:
        print("Student already exists.")
    else:
        gradebook[name] = []
        print(f"Student {name} was added.")


def add_score(gradebook):
    name = input("Enter Student Name: ")

    if name not in gradebook:
        print("Student not found.")
    else:
        try:
            score = int(input("Enter Score: "))

            if 0 <= score <= 100:
                gradebook[name].append(score)
                print("Score added.")
            else:
                print("Invalid score. Please enter a number between 0 and 100.")

        except ValueError:
            print("Invalid score. Please enter a number.")


def get_stats(scores):
    average = round(sum(scores) / len(scores), 1)
    lowest = min(scores)
    highest = max(scores)

    return average, lowest, highest


def show_stats(gradebook):
    name = input("Enter Student Name: ")

    if name not in gradebook:
        print("Student not found.")
        return

    scores = gradebook[name]

    if not scores:
        print(f"{name} has no scores yet.")
        return

    average, lowest, highest = get_stats(scores)

    passing_scores = [score for score in scores if score >= 50]

    print(f"Average: {average} Lowest: {lowest} Highest: {highest} Passing: {len(passing_scores)} of {len(scores)}")


def delete_student(gradebook):
    name = input("Enter Student Name: ")

    deleted_student = gradebook.pop(name, None)

    if deleted_student is not None:
        print(f"{name} was deleted.")
    else:
        print("Student not found.")


def main():
    gradebook = {
        "Joel": [85, 95, 70],
        "Anne": [95, 100, 100]
    }

    print("Commands available:\n"
          "list  - Display all students\n"
          "add   - Add a student\n"
          "score - Add a score\n"
          "stats - Display student statistics\n"
          "del   - Delete a student\n"
          "exit  - Exit program")

    command = input("Enter command: ")

    while command != "exit":

        if command == "list":
            list_students(gradebook)

        elif command == "add":
            add_student(gradebook)

        elif command == "score":
            add_score(gradebook)

        elif command == "stats":
            show_stats(gradebook)

        elif command == "del":
            delete_student(gradebook)

        else:
            print("Invalid command.")

        command = input("Enter command: ")

    print("Bye!")


if __name__ == "__main__":
    main()