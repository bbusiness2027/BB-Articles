# Zoho CRM Duplicate Leads: Find and Merge Repeats, Fix Blank Phone Numbers and Delete Old Leads

Zoho CRM duplicate leads usually come from one ordinary moment: the same parent calls twice, or the same Excel sheet is loaded twice. In our tuition centre list, two students were entered twice after a second import. Each copy had a different fee, a different subject and its own notes.

We cleaned that list on the free plan. One pair was merged fully, and a second pair was taken up to the last button. Below are the steps, the values that survived, and the one action in this job that has no way back.

**Quick answer:** open one of the repeated leads, click the three dots, and choose **Find and Merge Duplicates**. Tick the copies, click **Next**, choose the value to keep on each line, then click **Merge**. Notes and tasks move to the lead that stays. The merge cannot be undone.

## Zoho CRM merge duplicates on the free plan: what is included and what is paid

| Cleaning job | Free plan | Where it is |
| --- | --- | --- |
| Merge copies of one lead | Yes | Three dots on the lead page |
| Scan the whole list for repeats | No | Deduplicate, on higher plans |
| Stop a repeated phone number while saving | No | Unique Fields, on paid plans |
| Find leads with no phone number | Yes | Filter on the Leads list |
| Change one field on many leads | Yes | Mass Update |
| Delete many leads together | Yes | Mass Delete |
| Bring back a deleted lead | Yes, for 60 days | Recycle Bin in Setup |

So the free plan can merge repeats, but it will not go looking for them. You have to know which lead to open. Zoho lists the plan differences on its [feature comparison page](https://www.zoho.com/crm/complete-feature-list.html).

## Find and Merge Duplicates in Zoho CRM: where the option is

The option is not in the menu above the Leads list. We looked there first and found Mass Delete, Mass Update and Export, but nothing about duplicates. It sits inside each lead.

1. Open **Leads** and click the name of the repeated customer.
2. Click the three dots at the top right, next to **Edit**.
3. Click **Find and Merge Duplicates**.

The option is inside the lead, not above the Leads list.

If the option is missing for a staff member, their profile may not allow it. An administrator can check the permissions of that profile in Setup.

## Zoho CRM duplicate search criteria: name, school and phone

Zoho fills the search for you from the lead you opened. For Zoya it filled first name, last name, school and phone. Email and mobile had no value, so they stayed on None.

Zoho fills these lines from the lead you opened.

The setting to notice is **Match any of the criteria below**. With “any”, every student from the same school appears, even if the name is different. Our search for Om Pardeshi returned five leads, and only two of them were Om. The other three simply went to Sanskar High School.

- For a short list, keep “any” and tick only the right names.
- For a long list, remove the School or Company line with the red minus sign.
- Never tick everything in the results. These are possible matches, not confirmed ones.

Riya is listed only because she goes to the same school.

According to [Zoho's merge help page](https://help.zoho.com/portal/en/kb/crm/manage-crm-data/duplication-management/articles/merge-duplicate-record), you can merge up to three records at a time. For four copies, merge three first and then merge the result with the last one.

## Zoho CRM duplicate phone number not found: spaces and dashes matter

Here is the trap. Zoya's number was saved as 020-5407 9152 on one lead and 02054079152 on the other. Any person can see it is one number. Zoho compared the text.

We removed every line except Phone and searched again. Only one Zoya came back.

The dash and the space are enough to hide a repeat.

This is how a repeat stays hidden when the name is also spelled differently, such as Zoya and Zoaya. Two ways around it:

1. Change the condition beside Phone from **starts with** to **ends with**, and type only the last four digits. Both of Zoya's numbers end in 9152, so both leads match.
2. Choose one way of writing numbers and use it everywhere. We suggest digits only, with the first zero, because nobody has to remember where the dash goes.

## Zoho CRM merge leads: choosing the fee, class and phone to keep

After **Next**, Zoho shows both copies side by side. Tick **Show Conflicts Only** at the top right. The long list of fields shrinks to the lines that differ.

Record 1 is selected on every line until you change it.

The left column is the lead you will have at the end. **Record 1** was already chosen on every line, so a quick click on Merge keeps all its values. In both our pairs Record 1 was the older lead. That means the old fee of Rs. 2,750 would stay and the new fee of Rs. 2,850 would be lost.

Go line by line:

- **Fee, class, subject:** usually the newer copy is right. Select it on that line.
- **Parent name, address:** keep the copy that has a value. An empty circle with nothing beside it means that copy is blank.
- **Phone:** keep the number in your chosen style.
- **Description:** only one can stay. If both matter, cancel, copy one into a note, and start again.

**Select All** beside a record name picks every value from that copy. Use it only when one copy is better on every line.

## Zoho CRM merge cannot be undone: the warning before the last click

Clicking **Merge** opens one more box. It says attachments, leads and notes will move to the master lead, and that the action cannot be undone.

This is the last chance to cancel.

Take that second point seriously. After merging Om's two leads we opened the Recycle Bin within a few minutes, and the removed copy was not there. A lead you delete can wait in the bin. The copy that disappears in a merge did not.

Before the last click, check two things. Is it truly the same person, or two students with one family phone number? Have you saved any value that will not be kept? If you are unsure, click **Cancel**. We did that for Zoya, and both leads stayed as they were.

## Notes and tasks after merging two leads in Zoho CRM

To test this, we put one note on each copy of Om and one open task on the newer copy. Then we merged them, keeping the old parent name with the new fee and subject.

Blue values were kept. The old subject and fee were dropped.

Both notes and the open task are on the lead that stayed.

| Item | Before the merge | On the lead that stayed |
| --- | --- | --- |
| Notes | One on each copy | Both |
| Open task | Newer copy only | Moved across, same due date |
| Fee | Rs. 1,950 and Rs. 2,100 | Rs. 2,100, as we chose |
| Subject | Science and Maths | Maths, as we chose |
| Created time | 13 December and 14 December | 13 December, the older one |

The Timeline also shows “Lead Updated using Find and Merge” with the time and the user. It does not list the values that were dropped. Science is no longer visible as Om's earlier subject, so a fact like that belongs in a note before you merge.

## Find leads with no phone number in Zoho CRM

A lead without a number cannot be called, and it will not show up in a phone search for repeats. A filter finds them in a few seconds.

1. Open **Leads** and click **Filter**.
2. Type Phone in the filter search box and tick **Phone**.
3. Click the word **is** below it and choose **is empty**.
4. Click **Apply Filter**.

One lead out of 39 had no number.

Our list of 39 leads had one: Diya Salvi, whose Excel cell held two numbers and a comment. **Save filter** keeps this check ready for next time.

Use the same filter to find numbers that lost their first zero. Choose **starts with** and type your area code without the zero. For Pune that is 20.

## Zoho CRM mass update and mass delete for old leads

Both tools are in the three dots menu above the Leads list. They work the same way: set a condition, click **Search**, tick leads, then act.

Most old enquiries belong in the first two folders.

We searched Mass Delete for one school and got three leads. Nothing is ticked at this stage and nothing is removed by searching. We stopped here, because all three were students we wanted to keep.

Two points before you use it:

- The condition starts empty. It does not carry over the list you had open, so a delete page opened from “Student Enquiries” still needs its own condition.
- Old does not mean useless. Last year's enquiry may be this year's admission. Use **Mass Update** to change the Lead Status to Lost Lead first, and delete only wrong or test entries.

Take an export of the leads before any bulk delete. It is the simplest safety copy you can keep.

## Zoho CRM Recycle Bin: 60 days to restore a deleted lead

Open **Setup**, then **Data Administration**, then **Recycle Bin**.

A deleted lead can return. A merged copy cannot.

The page states its own rules. Deleted records stay for 60 days and are then removed permanently. Only users with an administrator profile can delete records from the bin. Staff can restore their own records. Notes and attachments cannot be restored in bulk while the lead they belong to is still in the bin, so restore the lead first.

## Prevent duplicate leads in Zoho CRM free: a five minute weekly check

Since the free plan will not stop a repeated phone number, the habit has to do it.

1. Before adding a lead, filter the list by Phone, choose **ends with**, and type the last four digits.
2. Load each Excel sheet once, and rename it with “done” after the import.
3. Write every phone number the same way.
4. Once a week, sort the Leads list by last name and look for neighbours with the same name.
5. Merge repeats the day you see them, while someone remembers which fee is right.

If your list grows beyond what one person can read, the [Deduplicate tool](https://help.zoho.com/portal/en/kb/crm/manage-crm-data/duplication-management/articles/auto-merge-duplicates) on the higher plans compares the whole list for you.

## How we tested duplicate leads in Zoho CRM

We used a tuition centre's list of 40 leads on the free plan, India data centre. Two students had been imported twice, with changed fees and subjects. We added notes and a task to one pair, merged it, and read the remaining lead and its notes back from the CRM. The second pair was cancelled at the warning. For Mass Delete we ran the search only. We did not delete leads or restore anything from the bin, so the 60 day rule is quoted from Zoho's own page.

## Zoho CRM duplicate leads: merging, contacts and recovery

### How do I merge two leads in Zoho CRM?

Open either lead, click the three dots, and choose **Find and Merge Duplicates**. Tick both leads, click **Next**, pick the values to keep and click **Merge**.

### Can I undo a merge in Zoho CRM?

No. Zoho says so in the warning box, and the removed copy was not in our Recycle Bin afterwards. The only protection is an export or a note made before merging.

### Why does Zoho CRM show leads that are not duplicates?

The search starts with “Match any of the criteria below”. One shared value, such as the same school or company, is enough to list a lead. Remove that line or change the setting to match all.

### Does Zoho CRM free remove duplicates automatically?

No. The free plan merges leads that you select yourself. The Deduplicate option, which checks a whole module, belongs to the higher plans.

### Can I merge a lead with a contact in Zoho CRM?

Find and Merge works inside one module, so it compares leads with leads. If the person is already a contact, convert the lead and add it to that contact instead.
