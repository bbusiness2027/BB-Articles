# Zoho CRM Import Data From Excel: Skipped Rows, Lost Zeros, Wrong Dates and Repeats

A Zoho CRM import data from Excel job ends with a green tick and one line: “Leads import has been completed”. We got that line for a sheet where six customers were left out. We got it again for a sheet where a fee of Rs. 1,900 became 19 paise.

So we imported five small sheets with the faults real sheets have: single names, phone numbers without the zero, dates typed four ways and customers who were already in the list. Below is what Zoho did with each one, and what to correct in Excel before you upload.

**Quick answer:** format the phone column as text, write fees as plain numbers, keep one date style, and give every row a last name. During the import, read the sample data on the Field Mapping page. Afterwards open **Import History** and check both the **Skipped** number and the **Warnings** column.

## Zoho CRM import errors: 10 faults in an Excel sheet and what each one did

| Fault in the sheet | What Zoho did | Did it tell us? |
| --- | --- | --- |
| Last Name left empty | Skipped the row | Yes, under Skipped |
| Phone saved as a number | Imported it without the first zero | No |
| Two numbers and a note in one phone cell | Added the lead, left Phone empty | Yes, as a warning |
| Fee typed as Rs. 1,900 | Saved Rs. 0.19 | No |
| Fee typed as 1,850 | Saved Rs. 1,850 | Nothing to report |
| Day and month read the wrong way round | 5 January became 1 May | No |
| Date typed as 5 Jan 2027 | Skipped the deal | Yes, under Skipped |
| Customer already in the list | Added a second copy | No |
| Subject that is not in the dropdown | Saved it as typed | No |
| Deal for a school not yet in Accounts | Skipped the deal | Yes, under Skipped |

The faults Zoho reports are the easy ones. The four to fear are the ones with “No” beside them, because the import looks perfect and the mistake surfaces weeks later on a phone call.

## Prepare an Excel sheet for Zoho CRM import: names, phones, fees and dates

Ten minutes here saves an evening of corrections. Work on a copy of the sheet.

1. Keep one heading row at the top, and one customer in each row below it.
2. Delete title lines, totals and empty rows.
3. Give **Last Name** a value in every row. If you have one name, it goes there.
4. Put one phone number in the phone column. Move the second number and notes to their own columns.
5. Type fees and amounts as plain numbers, without Rs. in front.
6. Use one date style in the whole column.
7. Spell dropdown words exactly as they are in Zoho.

On the free plan, our upload page allowed one file at a time, up to 5 MB and 1,000 records, in XLSX, XLS or CSV format. Leads also accept VCF, the contact format phones use. A bigger list has to be cut into parts.

## Zoho CRM field mapping: match Excel columns, including renamed fields

In Leads, open the arrow beside **Create Lead** and choose **Import Leads**. After the upload and a question about repeats, you reach the Field Mapping page. Each Excel heading is on the left, the Zoho field is in the middle, and two rows from your file are on the right.

Do not trust the matching blindly. We had renamed some lead fields for a tuition centre, so our sheet had the headings School, Class, Subject and Monthly Fee, spelled just like the fields. Zoho matched none of those four on its own. We picked each one from the list. The good part is that it remembered: when we uploaded the same sheet again, those columns were already matched.

A column with no match is simply not imported. Click **Unmapped Columns** on the left to see which ones will be left behind.

Leads had one more surprise. Our sheet had an Enquiry Date, and the lead fields had nowhere to put a date. We matched it to Description, where it is saved as plain text. You can read it there, but you cannot use it as a date.

## Phone numbers losing the first zero when you import Excel to Zoho CRM

Excel treats 02051478230 as a number and drops the zero, since a number does not start with one. Zoho then imports what Excel gives it.

![Zoho CRM Field Mapping page with phone sample 2051478230 missing its first zero beside 02053916402](https://bbusiness.online/wp-content/uploads/2026/12/zoho-crm-import-phone-number-missing-first-zero.png)

*The first phone sample has ten digits and the second has eleven.*

The fault is visible on the Field Mapping page, before anything is saved. The first sample has ten digits and the second has eleven. The first was stored in the sheet as a number and the second as text.

To correct a sheet that has already lost its zeros:

1. Add an empty column beside Phone.
2. If the damaged number is in G2, type `="0"&G2` in the new column and copy it down the damaged rows only.
3. Copy the results and paste them back over the old numbers as **values**.
4. Format the Phone column as **Text** so it does not happen again.

Numbers typed with a dash, such as 020-5274 1186, and numbers starting with +91 came through as they were typed. Excel never saw them as plain numbers.

The phone cell has another trap. One row had two numbers and “call after 6 pm” in the same cell. Zoho added the lead and left its Phone field empty.

![Zoho CRM Import Summary with 14 added records and an Invalid Data Phone warning for Diya Salvi](https://bbusiness.online/wp-content/uploads/2026/12/zoho-import-warning-invalid-data-phone.png)

*Nothing was skipped, yet row 14 came in without its phone number.*

Look at the top of that window: 14 added, 0 skipped. Anyone who stops there will never know that Diya's number is missing. The only sign is in the Warnings column, at the far right of the **Added** list.

## Wrong amounts after a Zoho import: how Rs. 1,900 became Rs. 0.19

Next to a money column, Zoho asks for a number format. We chose the plain one, 12345. Most rows were fine, and “1,850” with its comma was read correctly as well. Then there was the cell that said “Rs. 1,900”.

![Zoho CRM lead for Manasi Kulthe showing a monthly fee of Rs. 0.19 in place of Rs. 1,900](https://bbusiness.online/wp-content/uploads/2026/12/zoho-lead-monthly-fee-wrong-after-excel-import.png)

*The lead looks normal until you read the fee.*

It was saved as Rs. 0.19, with no error and no warning. The likely reason is the dot after Rs, which can be read as a decimal point. Whatever the reason, the result is a fee that is wrong by a factor of ten thousand.

Before you upload, select the money column in Excel and look at the total at the bottom of the window. If a cell is text, it is not counted. You can also use Find and Replace to remove “Rs. ” from the whole column in one go.

After the import, sort the list by that field. Amounts that are far too small come together at one end.

## Zoho CRM import date format: why 5 January was saved as 1 May

Deals have a Closing Date, and Zoho asks how the dates in your file are written. In our account it suggested dd/MM/yyyy, which is the Indian style. A different choice was one click away, so we imported three more deals with MM/dd/yyyy to see what a slip would cost.

![Zoho CRM Import Summary with closing dates 01/05/2027 and 01/08/2027 that were 5 and 8 January in Excel](https://bbusiness.online/wp-content/uploads/2026/12/zoho-deals-import-day-month-swapped.png)

*Two dates are swapped, one is correct, and the Warnings column is empty.*

5 January became 1 May. 8 January became 1 August. The third deal, 25 January, came out right, because there is no month 25 and Zoho read it the other way. That mix is the trouble. You open one deal, see a correct date, and assume the rest are fine.

With the right format chosen, this is how four styles of the same date behaved:

| How the date was written | Result with dd/MM/yyyy chosen |
| --- | --- |
| A real Excel date | 5 January, correct |
| 05/01/2027 typed as text | 5 January, correct |
| 2027-01-05 | 5 January, correct |
| 5 Jan 2027 | Skipped: “Unknown date format: please use the date format chosen during import” |

To check your own import, look at two deals whose day is 12 or lower. Those are the only ones that can be swapped.

## Duplicate leads after an Excel import: Zoho CRM checks Email, not Phone

Before the matching step, Zoho asks how to treat the rows: add them as new, update the ones that exist, or both. Below the first choice is **Skip Leads based on**.

![Zoho CRM import step with the Skip Leads based on list open, offering only Email and Lead Id](https://bbusiness.online/wp-content/uploads/2026/12/zoho-import-skip-leads-based-on-email-lead-id.png)

*These are the only two ways to catch a repeat on this page.*

On our free account that list had two entries, Email and Lead Id. Most small shops and tuition classes know a customer by phone number, and phone was not offered. Our sheet had two students who were already in the CRM, Om Pardeshi and Zoya Inamdar. Both were added again. Om's number was identical in both places, down to the dash, and it made no difference.

There is a way to find repeats before the import, in Excel:

1. Export your current leads from Zoho and paste their phone numbers into a second sheet called Old, in column A.
2. In both sheets, add a column that keeps only the last ten digits. For a number in A2, use `=RIGHT(SUBSTITUTE(SUBSTITUTE(A2,"-","")," ",""),10)`.
3. In the new sheet, count each number in the old list with COUNTIF. Any result above 0 is a customer you already have.
4. Move those rows out and update those customers by hand.

The last ten digits matter because people write the same number in different ways. Zoya was saved as 020-5407 9152 in one place and 02054079152 in the other.

If your customers do have email addresses, choose Email there and the job is easier. The Email column must then be matched, or Zoho refuses to go on. The last page also asks you to confirm that you have consent or a fair business reason to write to those people, so read it before you tick it.

## Dropdown values in a Zoho CRM import: Maths, maths and Mathematics

Our Subject field has fixed choices, and Maths is one of them. The sheet had three other spellings. Typing “maths” in small letters was corrected to Maths. “Mathematics” and “Maths & Science” were saved exactly as typed, though neither is on the list. Ours says Maths and Science, with the word “and”.

Nothing looks wrong when you open the lead. The cost comes later. When we asked for all students with the subject Maths, Tanmay, who had Mathematics, was not among them. If you call students by subject, he gets no call.

Use a filter on that column in Excel before the upload. It lists every spelling once, and the odd ones stand out.

## Zoho CRM import skipped records because Last Name was blank

This fault came from a tile shop sheet with 30 enquiries. Every column was matched, 7 mapped and 0 unmapped, so the page looked healthy.

![Import Leads field mapping page with 7 mapped and 0 unmapped columns before a sheet with blank last names is submitted](https://bbusiness.online/wp-content/uploads/2026/12/import-leads-all-columns-matched-blank-last-names.png)

*Seven columns matched, none left over. The blank cells further down the sheet are not mentioned.*

Matching checks headings, not cells. Six customers had given only one name, and it had been typed under First Name. Zoho skipped all six with this message: “The following mandatory field(s) were left empty: - Last Name”.

![Zoho import summary listing 6 skipped records with an empty Last Name column and a mandatory field error in each row](https://bbusiness.online/wp-content/uploads/2026/12/zoho-import-summary-skipped-rows-empty-last-name.png)

*Six rows, one shared gap. The Errors column gives the reason beside each row.*

Zoho counts the heading as row 1, so its row 4 is also row 4 in your sheet. Move the single name to Last Name and leave First Name empty. A dot or “NA” gets past the rule too, but you can search for Savita and you cannot search for a dot.

Other fields can be compulsory as well. Open **Create Lead** and look for the red edge. In our account, those were Last Name and Company. Every row needs a value in each of them.

## “Could not find a matching parent record”: import accounts before deals

Our first try with six admissions as deals added nothing at all. Five had the error “Could not find a matching parent record for this lookup field. - Account Name”, and the sixth had no closing date.

In plain words, a deal belongs to a customer, and Zoho will not create that customer for you during a deals import. The schools in our sheet were not in Accounts yet. We added them there, uploaded the same file again, and four of the six went in. The two left were the date typed as “5 Jan 2027” and the empty one.

So the order is customers first, deals second. Account names in the two sheets should be spelled the same.

## Zoho CRM Import History: find skipped rows and hidden warnings

Go to **Setup**, then **Data Administration**, then **Import**, and open the **Import History** tab. Click **View Imported Modules** under your import.

![Zoho CRM Import History page with 24 leads added, 0 updated and 6 skipped, with the Skipped count marked](https://bbusiness.online/wp-content/uploads/2026/12/zoho-import-history-24-added-6-skipped.png)

*Import History gives the real result: 24 added, 6 skipped.*

1. Add up Added, Updated and Skipped. The total should equal the rows in your sheet.
2. Click the **Skipped** number and read the Errors column. Hold the mouse over a short message to see all of it.
3. Click the **Added** number and scroll down the Warnings column.
4. Open three leads and compare phone, fee and date with the sheet.

For the skipped rows, do not upload the full sheet again, or the good rows will go in twice. Save only the corrected rows as a new file and import that. Our six corrected tile enquiries went in as 6 added and 0 skipped, and the list moved from 33 to 39.

![Zoho CRM leads list with the 6 skipped leads added under Last Name and a total of 39 records](https://bbusiness.online/wp-content/uploads/2026/12/zoho-leads-list-after-corrected-import.png)

*The six names are now under Last Name, and the total is 39.*

Zoho's [import help page](https://help.zoho.com/portal/en/kb/crm/data-administration/import-data/articles/import-data-into-a-crm-module) says the skipped list is kept for seven days. It also describes **Undo Import**, which appears when you point at an import in the history. According to that page it is open for 30 days and removes the records that were added, but it does not reverse changes made to old records.

## How we tested five Excel sheets in Zoho CRM

We made the faults on purpose and used two kinds of business. A tile shop sheet had 30 enquiries with six blank last names, followed by a corrected sheet of six. A tuition centre sheet had 14 student enquiries with one fault in most rows. Two admission sheets, of six and three deals, were for the dates. We imported the six-deal sheet twice, once before and once after adding the schools.

After each import we read the saved records and compared them with the sheet, cell by cell. That is how the 19 paise fee was found. All the tuition centre imports were done on the free plan.

We left the Email column out of the tuition import, so checking repeats by email is not tested here. We also did not try a file above 1,000 rows or use Undo Import. Limits by plan are on Zoho's [feature list](https://www.zoho.com/crm/complete-feature-list.html).

## Zoho CRM import data from Excel: CSV, row limits and missing leads

### Is CSV or XLSX better for a Zoho CRM import?

Keep it as XLSX. Both work, but opening a CSV file in Excel again can remove the zeros you just repaired. If someone sends you a CSV, check the phone column first.

### What is the Zoho CRM import limit on the free plan?

Our upload page showed 1,000 records and 5 MB for each file. The free plan also has a total of 5,000 records for the whole account, so bring in the customers you expect to call and leave the old ones in Excel.

### Does a Zoho import trigger workflow rules and follow-up tasks?

Only if you tick **Trigger configured automations** on the last page. It was not ticked when we reached it. Leave it that way for a big sheet, or your team may find a task for every row the next morning.

### Why are imported leads not showing in Zoho CRM when nothing was skipped?

Look at **Enable Manual Lead Approval** on the last page. With that on, imported leads wait for approval before they join the list. Also check which list you have open, since a saved list with a filter can hide new leads.

### Can I correct swapped dates after a Zoho deals import?

Yes. If only a few deals are wrong, open each one and change the date. If many are wrong, correcting them one by one takes longer than removing that import and loading the sheet again with the right format.
