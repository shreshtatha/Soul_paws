import java.util.Scanner; 
public class FactorialDemo { 
public static void main(String[] args) { 
Scanner myObj = new Scanner(System.in); 
System.out.println("Enter the number :" ); 
int number = myObj.nextInt(); // Reading user input 
int factorial = 1; 
for (int a = 1; a <= number; a++) { 
factorial = factorial * a; 
} 
System.out.println("Factorial of " + number + " is : " + factorial); 
} 
}