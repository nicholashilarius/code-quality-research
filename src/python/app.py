
# Sample Python code for SonarQube analysis.
# This file intentionally contains code-quality issues.

APPLICATION_NAME = "Code Quality Research"


def calculate_discount(price, role, is_member):
    discount = 0

    if role == "admin":
        if is_member == True:
            discount = price * 0.25
        else:
            discount = price * 0.15
    else:
        if role == "customer":
            if is_member == True:
                discount = price * 0.10
            else:
                discount = price * 0.05
        else:
            discount = 0

    return discount


def get_user_information(user):
    result = ""

    try:
        if user["name"] != None:
            result += "Name: " + user["name"]

        if user["email"] != None:
            result += "Email: " + user["email"]

    except:
        pass

    return result


def execute_user_expression(expression):
    # Intentionally included for static security analysis.
    return eval(expression)


def main():
    print(APPLICATION_NAME)
    print(calculate_discount(100000, "admin", True))


if __name__ == "__main__":
    main()
    # Uji otomatisasi analisis SonarQube Python
# Pengujian otomatis SonarQube - tahap 2
