# Chapter 13: Final Project — Local Testing

## Setup

Follow README.txt. Import database/webd166_final_quotes.sql into a new
myquotes database. Do not import myquotes.sql as well, since both files
contain the same five original quotations.

## Test the website

- Open http://localhost/chapter13/index.php and verify the latest, random,
  and random favorite quotations.
- Check the footer for Yana Tkachenko and the current year.
- Inspect the webd166 cookie in browser developer tools. Its value should
  be YANA WAS HERE and it should expire one hour after being set.
- Log in using the classroom demo account in README.txt. Confirm the
  administrator links appear and View All Quotes shows five starting rows.
- Add a temporary quotation containing BADWORD, badword and BadWord.
  Verify that every occurrence is replaced by seven asterisks.
- Edit that quotation, again using the different capitalizations, and
  mark it as a favorite. Verify the updated text and favorite status.
- Open View Favorites and confirm all favorite quotes appear in the table.
- Include < and & in the test quotation and confirm they display as text.
- Confirm deletion of only the temporary quotation; leave at least five
  records at the end.
- Log out. Check that only Login appears and direct access to Add, Edit
  and Delete is denied.
- Check keyboard navigation and a narrow browser window.

## Export and submit

Export myquotes using phpMyAdmin (Quick / SQL), save it as myquotes.sql
and replace the sample script in the chapter13 folder.
Update documentation.txt with actual testing results. Upload the folder
contents to the chapter13 directory of the existing webd166 GitHub repo.
Submit the folder URL in Canvas, not the ZIP archive.
