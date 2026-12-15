# My Developer Tool: PDO snippet creator

**Author:** Andrew Jones

## What it helps me do

This tool speeds up the creation oc php code for database operations. It can generate an INSERT, SELECT, statements using the ID. This tool gives me a starting place for writing my PDO database queries. 

## Run it
Open (http://localhost:8888/web-250/asgn14/index.php) in a browser while running mamp or xamp.

## My personal functional feature

I added a Download .txt button. It saves the generated PHP snippet as a text file named pdo-snippet.txt. To try it, generate a snippet and click Download .txt. Open the downloaded file to view the generated code.

## Two AI development notes

**AI tool or checkpoint used:** chatGPT

**Prompt 1 — build or understand:**

> can you add code that will download the txt file for the selected code and add it to the page. here is my code so far.

**What I did with the response:** I pasted the response into the asgn14 index.php and tested to see if the user was prompted to download. 

**Prompt 2 — improve or repair:**

> Fatal error: strict_types declaration must be the very first statement in the script in /Applications/MAMP/htdocs/web-250/asgn14/index.php on line 4

**What I did with the response:** I had an extra line at the top of the file that I deleted. 

## Three quick checks

Make one of these checks demonstrate your personal feature.

| Check | Input or action | Expected result | Actual result |
|---|---|---|---|
| Normal use | Enter `birds` as the table name and `common_name, scientific_name` as the fields. Select INSERT and click Generate code. | The tool should generate an INSERT statement with the selected fields and prepared-statement code. | The INSERT statement and PHP code generated successfully. |
| Different valid input | Enter `members` as the table name and `first_name, last_name, email` as the fields. Select SELECT by ID, click Generate code, and then click Download .txt. | The tool should generate a SELECT statement and download the generated code as a text file. | The SELECT statement generated successfully, and the `pdo-snippet.txt` file downloaded and opened with the generated code. |
| Blank or invalid input | Enter `birds;DROP` as the table name and click Generate code. | The tool should display an error and should not generate code using the invalid table name. | The tool did not generate a snippet. |

## How it works — three sentences in my own words

1. The tool takes the table name and any field_names in that table you want to access. 
2. The generate snippet creates the generated php code. 
3. The code is then returned into the text box on the page. 

## One last thought

I would design the tool to be purpose built for the assignment that I a completing. I would give it my whole database structure and have it parse through it and tell me if certain statements are not available. 
