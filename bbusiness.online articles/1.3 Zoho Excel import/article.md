---
article: 1.3
state: draft, to be extended
title: "Zoho CRM Import Skipped Records: How Six Blank Last Names Cost a Tile Shop Six Enquiries"
slug: zoho-crm-import-skipped-records-blank-last-name
seo_title: "Zoho CRM Import Skipped Records: Fix Blank Last Names"
seo_description: "Zoho CRM import skipped records and no warning? See where Zoho lists them, why a blank last name blocks a lead, and how to import only those rows again."
focus_keyword: zoho crm import skipped records
---

# Zoho CRM Import Skipped Records: How Six Blank Last Names Cost a Tile Shop Six Enquiries

Zoho CRM import skipped records are easy to miss, because the import still ends with a green tick and the words “Leads import has been completed”. You close the box, start calling, and only weeks later someone asks why a customer from the sheet was never rung.

We brought a sheet of 30 tile enquiries into the Leads module. Zoho added 24 and left out 6. The box on the screen said nothing about the six. This page shows where Zoho does list them, the exact error it gives, and how we got all of them in on the second try.

**Quick answer:** go to **Setup > Data Administration > Import > Import History**, click **View Imported Modules** and look at the **Skipped** number. Click it to see each row and its error. For leads, the usual gap is an empty Last Name. Fill that cell, save only the skipped rows as a new sheet, and import that sheet.

## Zoho CRM import skipped records hide behind a finished import

The trouble starts one step before the import. On the Field Mapping page, every column in our sheet was matched to a Zoho field. The left side said 7 mapped and 0 unmapped, which looks like a clean bill of health.

![Import Leads field mapping page with 7 mapped and 0 unmapped columns before a sheet with blank last names is submitted](images/import-leads-all-columns-matched-blank-last-names.png)

*Seven columns matched, none left over. The blank cells further down the sheet are not mentioned.*

Matching checks the headings, not the cells underneath. The page shows you two rows from the file, and in ours both had a last name. Nothing pointed to the gaps further down. Scroll through the Last Name column in the sheet itself before you reach this step. It takes a minute for a small shop's list.

Then the import runs, and a small Import Status box says “Leads import has been completed”. That is all it tells you. The message is accurate, since the import did finish. It leaves out the part you need, which is how many of your customers are still outside the CRM.

## Open Import History to find skipped leads in Zoho CRM

The Import Status box has a link to **Import History**. If you have closed it, use Setup, then Data Administration, then Import, and choose the Import History tab. Each import is listed with its time.

Click **View Imported Modules** under yours. A small table opens with three counts: Added, Updated and Skipped.

![Zoho CRM Import History page with 24 leads added, 0 updated and 6 skipped, with the Skipped count marked](images/zoho-import-history-24-added-6-skipped.png)

*Import History gives the real result: 24 added, 6 skipped.*

Compare Added plus Skipped with the number of rows in your sheet. Ours came to 30, so every row was accounted for. Make this check part of the job, like counting cash after closing. Zoho's [import help page](https://help.zoho.com/portal/en/kb/crm/data-administration/import-data/articles/import-data-into-a-crm-module) says the skipped list is kept for imports from the last seven days, so do not leave it for the month end.

## “The following mandatory field(s) were left empty: - Last Name”

Click the Skipped number and Zoho opens an Import Summary. It lists the skipped rows with a Warnings column and an Errors column. All six of ours had the same error, the one in the heading above.

![Zoho import summary listing 6 skipped records with an empty Last Name column and a mandatory field error in each row](images/zoho-import-summary-skipped-rows-empty-last-name.png)

*Six rows, one shared gap. The Errors column gives the reason beside each row.*

Look at what these rows have in common. Suresh, Savita, Imtiyaz, Vaishali, Madhuri and Rajesh each gave one name. Whoever kept the sheet typed it under First Name, as anyone would. The company, phone number and city were all filled in, and none of that helped.

The row numbers are worth knowing about. Zoho counts the heading as row 1, so its row 4 is row 4 in your spreadsheet too. You can go straight to the right line without counting.

The error text is cut short on the screen. Widen the column or use **Download list of records with error** at the top right to read it in full and keep a copy.

## Which blank cells make a Zoho lead import skip a row

| Cell left empty in your sheet | What happened or what to expect | What to do |
| --- | --- | --- |
| Last Name | Skipped, with the mandatory field error | Put the customer's only name here |
| First Name | Imported; six of our leads have none | Leave it empty if you do not know it |
| Email | Imported; our sheet had no email column at all | Add it later when the customer shares it |
| Company | Marked as required on our Create Lead form, so fill it | Use the shop name, or the person's name |

The rule comes from the layout, not from the import. Open **Create Lead** and look for the fields with a red edge. Those are the ones Zoho will not do without. In our account they were Last Name and Company. If somebody made another field mandatory in your account, a sheet without it will be skipped for the same reason.

## Fix the skipped rows and import only those leads again

Do not upload the whole sheet a second time. The 24 good rows are already in, and adding them as new leads would give you two of each.

1. Download the list of records with errors, or copy the skipped rows into a new sheet with the same headings.
2. Move the single name from First Name to **Last Name**. Leave First Name empty.
3. Save it with a clear name. Ours was called six-corrected-enquiries.
4. In Leads, open the arrow beside Create Lead and choose **Import Leads**.
5. Pick **Add as new Leads**, check the matching, and submit.

![Zoho CRM leads list with the 6 skipped leads added under Last Name and a total of 39 records](images/zoho-leads-list-after-corrected-import.png)

*The six names are now under Last Name, and the total is 39.*

The second import took a few moments and reported 6 added and 0 skipped. The list went from 33 to 39: 9 leads from before, 24 from the first sheet and 6 from the corrected one.

Why not type a dot or “NA” in Last Name? It gets past the rule, and you pay for it later. Searching for Savita is easy. Searching for a dot is not, and a message that opens with “Dear NA” costs you more than the time you saved.

## Assign a default value, or fix the sheet by hand?

The Field Mapping page has a button called **Assign Default Value**. Zoho's help describes replacing empty values so that a row with a missing mandatory field can still come in. We have not used it here, and for names we would not. Every gap gets the same word, so six different customers would share one last name.

Keep it for fields where one answer fits everybody, such as a city when the whole sheet is from Pune. For names, six corrections by hand are quicker than six apologies.

## Two settings on the last import page small teams should read

**Trigger configured automations.** This box was unticked when we reached it, and we left it that way. We have a rule that makes a call-back task for each new lead, and 24 tasks landing at once would have buried the day's real work. Tick it only when you want a task for every row.

**Enable Manual Lead Approval.** With this on, imported leads wait for someone to approve them before they join the list. If your Skipped count is zero and the leads are still missing, check whether this was ticked.

If an import goes badly wrong, hover over it in Import History and use **Undo Import**. Zoho says it works for imports from the last 30 days and removes records that were added. It does not reverse updates to existing records, so download a copy of your leads before any import that changes them.

## Import limits on the Zoho CRM free plan

Zoho's import page gives the free plan 1,000 rows for each import and a file size of up to 25 MB. Paid plans start at 20,000 rows. Our account was still in its trial of a higher plan, so its upload page showed a limit of 100,000. Do not plan around that figure if you are staying free.

The [edition table](https://www.zoho.com/crm/complete-feature-list.html) also limits a free account to 5,000 records in total, across every module. Four full sheets of 1,000 would take most of it. Bring in the people you expect to call this season and leave the old diary in the drawer.

## How we tested these skipped records

We made the gaps on purpose. The sheet had 30 rows, 24 complete and 6 with the last name left out, spread between row 4 and row 30. We imported it at 09:43 PM on 13 December, searched the Leads module for the phone numbers in the sheet, and found exactly 24. After the corrected sheet at 09:50 PM, the same search found 30.

We did not test a sheet above the row limit, duplicate matching or Undo Import. Those parts follow Zoho's help pages. Our [editorial policy](https://bbusiness.online/editorial-policy/) explains how we correct a page when something changes.

## Zoho CRM import skipped records: questions from small shops

### Why does Zoho need a last name when my customers give only one?

Last Name is the field Zoho uses to name a lead, so it cannot be empty. First Name can. When a customer gives a single name, put it in Last Name. The lead then appears under that name in lists and in search.

### Can I import the same sheet again after correcting it?

You can, but the rows that went in the first time would be added again unless you tell Zoho what to skip. The Actions step has a “Skip Leads based on” choice for this. Importing only the corrected rows is simpler and leaves nothing to check afterwards.

### Where do I download the skipped rows?

Open Import History, click View Imported Modules, then the Skipped number. The link called Download list of records with error is at the top right of that window. Zoho keeps it for seven days after the import.

### Does a skipped row mean my file is damaged?

No. A skipped row was read correctly and turned down for a reason, which Zoho shows in the Errors column. The other rows are not affected. A damaged or unsupported file would normally stop at the upload step instead.

---

## SEO details

| Field | Value |
| --- | --- |
| SEO title | Zoho CRM Import Skipped Records: Fix Blank Last Names |
| Meta description | Zoho CRM import skipped records and no warning? See where Zoho lists them, why a blank last name blocks a lead, and how to import only those rows again. |
| URL slug | zoho-crm-import-skipped-records-blank-last-name |
| Focus keyword | zoho crm import skipped records |
| Post title (H1) | Zoho CRM Import Skipped Records: How Six Blank Last Names Cost a Tile Shop Six Enquiries |
| Status | draft, to be extended |

## Image SEO

| Image | Title | Alt text | Caption | Description |
| --- | --- | --- | --- | --- |
| ![](images/import-leads-all-columns-matched-blank-last-names.png) | Zoho CRM import leads page with all columns matched | Import Leads field mapping page with 7 mapped and 0 unmapped columns before a sheet with blank last names is submitted | Seven columns matched, none left over. The blank cells further down the sheet are not mentioned. | The Field Mapping step of a lead import. Every column of a 30 row enquiry sheet is matched to a CRM field, and two rows from the file are shown beside the fields. |
| ![](images/zoho-import-history-24-added-6-skipped.png) | Zoho CRM import skipped records: 24 added, 6 skipped | Zoho CRM Import History page with 24 leads added, 0 updated and 6 skipped, with the Skipped count marked | Import History gives the real result: 24 added, 6 skipped. | The Import History tab under Data Administration. The modules table is open for one leads import and the Skipped count of 6 is marked as the number to click. |
| ![](images/zoho-import-summary-skipped-rows-empty-last-name.png) | Zoho lead import skipped rows with empty Last Name | Zoho import summary listing 6 skipped records with an empty Last Name column and a mandatory field error in each row | Six rows, one shared gap. The Errors column gives the reason beside each row. | The Skipped Records tab of an import summary. It lists sheet rows 4, 9, 13, 19, 25 and 30 with first name, company, phone and city present and last name missing. |
| ![](images/zoho-leads-list-after-corrected-import.png) | Skipped leads in Zoho CRM after the corrected import | Zoho CRM leads list with the 6 skipped leads added under Last Name and a total of 39 records | The six names are now under Last Name, and the total is 39. | A leads list after a second import of only the corrected rows. The six shop owners appear near the top and the record count has gone from 33 to 39. |
