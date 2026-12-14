---
article: 1.4-part-1
state: part of 1.4, do not publish alone
title: "Zoho CRM Free Custom Fields Are Locked: How a Tuition Centre Can Rename the Default Fields Instead"
slug: zoho-crm-free-custom-fields-rename-default-fields
seo_title: "Zoho CRM Free Custom Fields Locked? Rename Default Fields"
seo_description: "Zoho CRM free custom fields are locked, but you can rename default fields. See how a tuition centre gets Class, Subject and Monthly Fee without paying."
focus_keyword: zoho crm free custom fields
---

# Zoho CRM Free Custom Fields Are Locked: How a Tuition Centre Can Rename the Default Fields Instead

Zoho CRM free custom fields are locked. The free plan lets you open the form editor and shows you every field type, but all of them are switched off. For a tuition centre that needs Class, Subject and Parent Name on each enquiry, that looks like the end of the road.

It is not. On our own free account we could rename the fields Zoho already gives you and change the choices inside them. Five renames later, a lead form made for company sales was asking for School, Class, Subject, Monthly Fee and Parent Name.

**Quick answer:** open **Create Lead**, click **Edit Page Layout**, use the three dots on a field you do not need, choose **Edit Properties**, change the Field Label and save. You get your own column names without paying. You cannot add extra fields, so you have to choose which default ones to give up.

## What the free plan shows when you try to add custom fields in Zoho CRM

The editor opens normally. On the left is a panel called New Fields with Single Line, Pick List, Date, Number and the rest. On the free plan all of them are grey and inactive.

This catches people who signed up recently. Our account opened on a 15-day Enterprise trial, and Custom Fields are listed on the paid plans. If you are still inside a trial, do not build your enquiry form around fields that the free plan does not include. We checked this after moving to the free plan.

The button for creating a second layout was also grey. One module gets one form, so a centre that also sells books cannot keep a separate form for that.

Zoho's [feature list by edition](https://www.zoho.com/crm/complete-feature-list.html) is the page to check before you plan around any of this, since plans do change.

## Rename Zoho CRM default fields to match a tuition enquiry sheet

Write down the columns in your notebook or sheet first. Then pair each one with a default field of the same kind. The kind matters more than the name: money needs a currency field, and a fixed set of answers needs a dropdown.

| What the centre writes | Default field we used | Kind of field | Why it fits |
| --- | --- | --- | --- |
| School | Company | Text, required | Every student has one, so the required rule does no harm |
| Class | Title | Text, 100 characters | Holds “Class 9” or “Class 12 Commerce” |
| Subject | Industry | Dropdown | The choices can be replaced with your own |
| Monthly fee | Annual Revenue | Currency | Shows the amount in rupees |
| Parent's name | Skype ID | Text, 50 characters | Few centres need the original |

Student name stays in First Name and Last Name. Phone and Lead Source are useful as they are.

### Steps to rename a field on the Zoho CRM free plan

1. Go to **Leads** and click **Create Lead**.
2. Click **Edit Page Layout** beside the heading. The editor opens in a new tab.
3. Find the field, click its three dots and choose **Edit Properties**.
4. Type the new name in **Field Label** and click **Done**.
5. Repeat for the others, then click **Save** at the top right.

Nothing changes for your staff until that last Save. Zoho then shows “Leads module updated successfully”, and the new names appear on the form, in the lead and in the list.

## Change the Industry dropdown into your own subject list

Industry arrives with choices such as Data/Telecom OEM and Government/Military. No parent has ever walked in asking for those.

In the same Edit Properties box, the gear icon beside Pick List Option has **Add Bulk Options**. We typed six subjects, one on each line, and added them together.

![Pick List Properties box with the Industry field renamed Subject and tuition subjects added as choices](images/rename-industry-dropdown-to-tuition-subjects.png)

*Industry is now Subject, with the centre’s own choices in the list.*

Our subjects landed at the end of the list, under the old choices. You can remove the old ones with the minus button beside each choice. We left them in because other leads in this account were already using them. In a fresh account, clear them before you enter your first student, so nobody has to scroll past them.

Keep the list short. “Maths and Science” is worth its own choice if half your students take both, because this kind of dropdown accepts one answer only.

## What a student enquiry looks like with the renamed fields

Here is one lead after the change. Aarohi is in Class 9 and wants Maths and Science at Rs. 2,400 a month. The fee sits in what used to be Annual Revenue, and Zoho adds the rupee sign by itself.

![Student lead page with Subject, Monthly Fee and Parent Name shown in renamed default fields](images/student-enquiry-with-renamed-lead-fields.png)

*Subject, fee and parent in one lead. The Skype icon gives away what the last field used to be.*

Now look at the parent's name. It has a small Skype icon and behaves like a link, because Zoho still treats the field as a Skype ID underneath. The new label is only a label.

It is harmless on screen, but it tells you how to choose. If that icon will confuse your front desk, keep the parent's name in the Description box, or make the parent the lead and write the student's name in Title. Test one lead before you rename everything.

## See class and subject in the Zoho CRM leads list

Renamed fields can be list columns too. Click the small icon at the right end of the heading row, choose **Manage Columns**, tick the ones you want and save.

![Leads list of seven tuition enquiries with School, Class and Subject columns on the Zoho CRM free plan](images/tuition-enquiries-list-class-and-subject-columns.png)

*Class and Subject work as list columns, so the front desk can scan the whole sheet.*

Now the list answers the questions a centre actually gets asked. Who wants Class 10? Two students, Om and Vedant. Who asked for all subjects? Zoya and Mrunal. You can see it without opening a single lead.

The rows below our students belong to other enquiries, which is why their Class and Subject are empty. It also shows the cost of renaming: the new label applies to every lead in the module, old ones included. A salon's lead now shows its business name under School. Rename only when the whole account is for one kind of work.

## Where renamed Zoho fields go when a lead is converted

When a student joins and you click Convert, Zoho splits the lead into a contact and an account. We read the field settings to see where each renamed field is sent.

| Renamed field | Where it goes on conversion | Name it will have there |
| --- | --- | --- |
| School | Account | Account Name |
| Class | Contact | Title |
| Subject | Account | Industry |
| Monthly Fee | Account | Annual Revenue |
| Parent Name | Contact | Skype ID |

The old names come back, because we renamed the fields in Leads only. There is a second problem. Subject and fee belong to a student, yet they land on the account, and the account is the school. Two students from Nutan Vidyalaya would share one school record with one fee on it.

So we would not convert students at all in this setup. Keep them in Leads, use Lead Status to mark who has joined, and treat the module as your register. If you do need contacts and deals, rename those fields as well and put the fee on the deal.

## When a tuition centre should stop renaming and pay for custom fields

Renaming works while your sheet has five or six special columns. It stops working when you need any of these:

- A date of your own, such as a fee due date or a trial class date. The lead form has no spare date field, though a task with a due date covers many cases.
- Several subjects ticked for one student.
- A separate form for a second line of business.

Custom Fields are listed from the Standard plan upwards on Zoho's plan screen. Before you pay, run the renamed form for a month. You will know by then which missing field hurts.

## How we tested Zoho CRM free without custom fields

We did this on 13 December, on an India data centre account, after it had moved to the free plan. We renamed five fields, added six subjects to the dropdown, entered seven student enquiries and checked them in the form, the lead page and the list. The conversion table comes from the field settings in the same account. We did not convert a student to confirm it on screen.

Zoho's help page on [creating custom fields](https://help.zoho.com/portal/en/kb/crm/customize-crm-account/customizing-fields/articles/use-custom-fields) covers the same editor for paid plans. Our [editorial policy](https://bbusiness.online/editorial-policy/) explains how we correct a page when a plan changes.

## Zoho CRM free custom fields: questions from tuition centres

### Can I add even one custom field on the Zoho CRM free plan?

Not in our account. Every type in the New Fields panel was grey, including the plain Single Line one. Renaming a default field is the closest thing, and it needs no upgrade.

### Will renaming a field delete the data already in it?

No. The values stay where they are and only the heading changes. That is why you should check old leads first. A lead with “Founder” under Title will show “Founder” under Class after the rename.

### Can I change a renamed field back later?

Yes. Open Edit Properties again and type the old name. If you added dropdown choices, remove them too, once no lead is using them.

### Do renamed fields work when I import a sheet?

The renamed field keeps its place in the module, so you can match your sheet's column to it on the mapping page. Check each match by eye before you submit, because a column called Class may not be paired for you.

---

## SEO details

| Field | Value |
| --- | --- |
| SEO title | Zoho CRM Free Custom Fields Locked? Rename Default Fields |
| Meta description | Zoho CRM free custom fields are locked, but you can rename default fields. See how a tuition centre gets Class, Subject and Monthly Fee without paying. |
| URL slug | zoho-crm-free-custom-fields-rename-default-fields |
| Focus keyword | zoho crm free custom fields |
| Post title (H1) | Zoho CRM Free Custom Fields Are Locked: How a Tuition Centre Can Rename the Default Fields Instead |
| Status | part of 1.4, do not publish alone |

## Image SEO

| Image | Title | Alt text | Caption | Description |
| --- | --- | --- | --- | --- |
| ![](images/rename-industry-dropdown-to-tuition-subjects.png) | Rename Zoho CRM default fields: Industry changed to Subject | Pick List Properties box with the Industry field renamed Subject and tuition subjects added as choices | Industry is now Subject, with the centre’s own choices in the list. | The properties box of a default dropdown field. The label reads Subject and the choices include Science, Maths and Science, and English. |
| ![](images/student-enquiry-with-renamed-lead-fields.png) | Student enquiry in Zoho CRM with renamed fields | Student lead page with Subject, Monthly Fee and Parent Name shown in renamed default fields | Subject, fee and parent in one lead. The Skype icon gives away what the last field used to be. | A student enquiry for Class 9. The subject is Maths and Science, the monthly fee is Rs. 2,400 and the parent name sits in the old Skype ID field. |
| ![](images/tuition-enquiries-list-class-and-subject-columns.png) | Zoho CRM leads list with class and subject columns | Leads list of seven tuition enquiries with School, Class and Subject columns on the Zoho CRM free plan | Class and Subject work as list columns, so the front desk can scan the whole sheet. | A leads list for a tuition centre. Seven students appear with school, class and subject, above older enquiries from other businesses. |
