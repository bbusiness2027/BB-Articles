---
article: 1.4-part-2
state: part of 1.4, do not publish alone
title: "Zoho CRM Free Record Limit: Why a Shop With 57 Leads Had Already Used 128 of Its 5,000 Records"
slug: zoho-crm-free-record-limit-data-storage
seo_title: "Zoho CRM Free Record Limit: What Uses Up the 5,000"
seo_description: "Zoho CRM free record limit: 5,000 covers leads, tasks, calls and notes. See how to check Zoho CRM data storage and make the free plan last longer."
focus_keyword: zoho crm free record limit
---

# Zoho CRM Free Record Limit: Why a Shop With 57 Leads Had Already Used 128 of Its 5,000 Records

The Zoho CRM free record limit is 5,000, and most owners read that as 5,000 customers. It is not. Leads, deals, tasks, meetings, calls and even notes are all counted together.

We opened the storage page of our own free account to see how that works out. The account had 57 leads. It had used 128 records.

**Quick answer:** go to **Setup**, then **Data Administration**, then **Storage**. The Data Storage tab shows how many of your 5,000 records are left and which module is using them. Every note and task you add to a lead takes one more. Anything lying in the recycle bin counts as well.

## Where to check Zoho CRM data storage on the free plan

Click the gear icon at the top right and look for Data Administration in the left menu. Storage is near the end of that group. You need to be the administrator, which in a small team is usually the person who signed up.

![Zoho CRM free plan Storage page with 4,872 records available out of 5,000 and the time of the last count](images/free-plan-record-limit-storage-meter.png)

*The number shown is what is left. The time of the last count is under the bar.*

The big number is what is left, not what is used. Ours said 4,872 available, so 128 were gone. The thin orange strip at the start of the bar is the used part.

Look at the line under the bar too. It gives the time of the last count, because this page is not live. When we first opened it in the morning, it still showed 68 records and 10 leads, although we had added dozens of leads the evening before. The words “Calculation In Progress” were under the bar. We came back a little later and the correct figures were there, stamped 6:00 AM.

So if you have just imported a sheet or deleted old leads, do not trust the number you see in that minute. Open the page again later and read the time first.

## What counts towards the 5,000 records in Zoho CRM

Scroll down to Usage Details and you get the list by module. This is the part that surprises people.

![Usage Details table on the Zoho CRM storage page listing records used by leads, deals, tasks, meetings and notes](images/data-storage-usage-by-module.png)

*Every module draws from the same 5,000 records, and notes are in the list too.*

| Module | Records in our account | Space shown |
| --- | --- | --- |
| Leads | 57 | 114 KB |
| Deals | 15 | 30 KB |
| Accounts | 15 | 30 KB |
| Tasks | 14 | 28 KB |
| Contacts | 10 | 20 KB |
| Meetings | 9 | 18 KB |
| Notes | 6 | 6 KB |
| Calls | 2 | 4 KB |
| Total | 128 | 250 KB |

Add up the middle column and you get exactly the 128 that the meter had taken away. Less than half of it was leads.

### Does a short note use a full record?

Yes, going by our numbers. A note takes 1 KB of space and a lead takes 2 KB, so you might expect a note to cost half. The total only comes to 128 if each of the six notes is counted as one full record. “Called, no answer” costs as much as a new customer.

### Does a new Zoho account start at zero?

Ours did not. Zoho places some example entries in a new account so that the screens are not blank, and they are counted like everything else. That is why the page was already showing 68 before our own work appeared in it.

## How many records one shop enquiry really takes

Open any lead and look at the list on its left side. The small numbers there tell you what is attached to it.

![Lead page in Zoho CRM with one note and one open task, which together use three records](images/one-enquiry-note-and-task-record-count.png)

*One enquiry with a note and a task. That is three records, not one.*

Rakesh Patil asked for bathroom tiles for a new showroom. We saved the enquiry, wrote a note after the call and set a task to send the quote. One customer, three records, all in the first hour.

Here is what that habit does over time, if you use the same steps for every enquiry:

| How you work | Records for each enquiry | Enquiries before 5,000 is full |
| --- | --- | --- |
| Lead only | 1 | 5,000 |
| Lead, one note, one task | 3 | About 1,660 |
| Lead, two notes, one task, one call | 5 | 1,000 |
| Lead, four notes, two tasks, one call | 8 | 625 |

A tile shop with eight enquiries a day, six days a week, gets around 200 a month. At five records each, the free plan lasts about five months. At two records each, it lasts a year. The customers are the same. Only the way of writing them down is different.

## Read this before you click Untouched Records in Zoho storage

Beside the meter there is a yellow box that says how many records you can free. Click **Show** and it splits into Recycle Bin, Junk and Untouched Records, each with a delete icon.

Zoho explains Untouched Records as records with no activity for the last 3 months. Our account was one day old. It still listed 70 of them.

![Untouched Records box in Zoho CRM storage listing 45 leads and 14 tasks from a one-day-old account](images/untouched-records-open-tasks-warning.png)

*A one-day-old account with 70 “untouched” records, open tasks included.*

All 14 tasks were in that list, including a call back to a customer that was due the same day. So were 45 of our 57 leads, 9 meetings and 2 calls.

We did not click the delete icon, and we suggest you do not either until you have looked inside. Zoho's help page says this clean-up removes the records permanently. One click there could take away this week's follow-ups.

The other two lines are easier to judge. Junk means leads you have marked as junk yourself. Recycle Bin means things you have already deleted once.

## How to stay under the Zoho CRM free record limit without losing customers

### Put first details in the Description box

Description is a part of the lead, so filling it costs nothing extra. Size, budget, area and brand can all go there when you create the lead. Keep notes for what happens later.

### Add to the last note instead of starting a new one

If you call the same person three times in a week, edit the note and add a line with the date. Three calls then use one record, not three.

### Create a task only when there is a date to keep

“Send quote on Tuesday” deserves a task. “Interested customer” does not. Lead Status already does that job without using a record.

### Export old enquiries, check the file, then delete

Once or twice a year, filter the leads that are lost or very old. Export them, open the file and check that the phone numbers are in it. Only then delete them from the CRM.

### Remember the recycle bin

Deleting alone does not bring the number down, since the page says the total includes what is in the recycle bin. Zoho keeps deleted records there for 60 days and then removes them for good. You can clear them sooner if you are sure, but after that there is no way back.

## How we checked the Zoho CRM free record limit

We read these figures on the morning of 14 December, in our own account on the India data centre, the day after it moved to the free plan. We compared the module list with a separate count of the records in the account. Deals, accounts, contacts, tasks and notes matched. Leads showed one more on the storage page than in our own count, and we could not find out why.

We did not fill the account to 5,000, so we have not seen the message that appears at that point. Zoho's page on [managing data storage](https://help.zoho.com/portal/en/kb/crm/manage-crm-data/storage-space/articles/manage-data-storage) gives the 5,000 figure for the free plan but does not describe what happens when it is full. We also did not delete anything to test the clean-up. The 60-day rule comes from Zoho's page on the [recycle bin](https://help.zoho.com/portal/en/kb/crm/manage-crm-data/recycle-bin/articles/recycle-bin). Our [editorial policy](https://bbusiness.online/editorial-policy/) explains how we update a page when a vendor changes its rules.

## Zoho CRM free record limit: questions from small shops

### Is the 5,000 limit for each user or for the whole account?

It is for the whole account. The storage page shows one meter for the organisation. If three people share the free plan, they share the same 5,000 records too.

### Do photos and attached files use up the 5,000 records?

They are measured on a different tab. The Storage page has separate tabs for Data Storage, File Storage and Email Storage. A site photo attached to a lead goes under files, so it does not compete with your leads in the record list.

### Will a big import push a small shop over the limit?

It can use a large part in one go, because every row becomes a record. Before you import an old sheet, remove the repeated rows and the people you will never call again. A sheet of 2,000 names takes 40 percent of the plan before anybody has written a single note.

### When is it worth paying for more records?

Pay when the records are real customers you still speak to, not old tasks and one-line notes. Zoho's plan screen showed 100,000 records for the Standard plan when we checked. Clean up first, wait for the page to count again, and then see how many months you have left.

---

## SEO details

| Field | Value |
| --- | --- |
| SEO title | Zoho CRM Free Record Limit: What Uses Up the 5,000 |
| Meta description | Zoho CRM free record limit: 5,000 covers leads, tasks, calls and notes. See how to check Zoho CRM data storage and make the free plan last longer. |
| URL slug | zoho-crm-free-record-limit-data-storage |
| Focus keyword | zoho crm free record limit |
| Post title (H1) | Zoho CRM Free Record Limit: Why a Shop With 57 Leads Had Already Used 128 of Its 5,000 Records |
| Status | part of 1.4, do not publish alone |

## Image SEO

| Image | Title | Alt text | Caption | Description |
| --- | --- | --- | --- | --- |
| ![](images/free-plan-record-limit-storage-meter.png) | Zoho CRM free record limit on the Storage page | Zoho CRM free plan Storage page with 4,872 records available out of 5,000 and the time of the last count | The number shown is what is left. The time of the last count is under the bar. | The Data Storage tab on the free plan. It shows 4,872 of 5,000 records available, a small used part on the bar and the time of the last count, 6:00 AM. |
| ![](images/data-storage-usage-by-module.png) | Zoho CRM data storage usage by module | Usage Details table on the Zoho CRM storage page listing records used by leads, deals, tasks, meetings and notes | Every module draws from the same 5,000 records, and notes are in the list too. | Usage Details by module. Leads use 57 records, deals 15, accounts 15, tasks 14, contacts 10, meetings 9 and notes 6, all from the same 5,000. |
| ![](images/one-enquiry-note-and-task-record-count.png) | How many records one enquiry uses in Zoho CRM | Lead page in Zoho CRM with one note and one open task, which together use three records | One enquiry with a note and a task. That is three records, not one. | A tile enquiry with one note about the call and one open task. Together with the lead they use three records of the free plan. |
| ![](images/untouched-records-open-tasks-warning.png) | Untouched Records in Zoho CRM storage with open tasks | Untouched Records box in Zoho CRM storage listing 45 leads and 14 tasks from a one-day-old account | A one-day-old account with 70 “untouched” records, open tasks included. | The Untouched Records box lists 45 leads, 14 tasks, 9 meetings and 2 calls in a new account, including tasks that are due this week. |
