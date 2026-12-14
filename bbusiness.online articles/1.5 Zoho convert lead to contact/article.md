# Zoho CRM Convert Lead to Contact: What Happens to Notes, Tasks and Renamed Fields

When you use Zoho CRM convert lead to contact, one enquiry splits into two or three records. The person becomes a contact, the company becomes an account, and you can add a deal for the money. Most details follow along. A few land in a place you would never look, and some do not land anywhere.

We found this out with a tuition centre's enquiries. Two students from the same school were converted a minute apart. Afterwards the first student's monthly fee was sitting on the school, and the second student's fee was on no contact, account or deal. This page shows what moved, what did not, and how we got the missing fee back.

**Quick answer:** open the lead, press **Convert**, tick **Create a new Deal for this Account**, and type the amount and a proper deal name yourself. Notes and tasks move on their own. Before converting, write anything you cannot afford to lose in a note. Conversion cannot be undone.

## What one Zoho lead turns into after conversion

The tuition centre keeps its enquiries in Leads, with some default fields renamed. Company is called School, Title is Class, Industry is Subject, Annual Revenue is Monthly Fee, and Skype ID holds the parent's name. This is a common way to manage on the free plan, where new custom fields are locked.

Those new names belong to the Leads module only. After conversion the same details appear under the old names, spread over three records. This is where Ritika's enquiry went:

| On the lead | Value | Contact | Account | Deal |
| --- | --- | --- | --- | --- |
| School | Saraswati Vidya Mandir | Linked account | Account Name | Deal name and linked account |
| Class | Class 9 | Title | Not copied | Not copied |
| Parent Name | Girish Dandekar | Skype ID | Not copied | Not copied |
| Phone | 020-5362 8174 | Phone | Phone | Not copied |
| Lead Source | External Referral | Lead Source | Not copied | Lead Source |
| Description | Wants the evening batch | Description | Description | Description |
| Subject | Maths and Science | **Not copied** | Industry | **Not copied** |
| Monthly Fee | 2,650 | **Not copied** | Annual Revenue | **Amount left empty** |

Read the last two rows again. The student's own contact has neither the subject nor the fee.

![Zoho CRM account page for a school with a student's fee of Rs. 2,650 shown as Annual Revenue](https://bbusiness.online/wp-content/uploads/2026/12/zoho-crm-account-lead-monthly-fee-saved-as-annual-revenue.png)

*The fee left the student and arrived on the school as its annual revenue.*

A school with an annual revenue of 2,650 rupees makes no sense to anyone who opens it next month. The school now also carries the father's phone number, because the phone is copied to both the contact and the account.

## Convert a lead to a contact in Zoho CRM without losing the fee

Zoho suggests a deal name and leaves the rest to you. The suggested name is the company, which for a tuition centre means the school. Ten students from one school would give you ten deals with the same name.

1. Open the lead and press **Convert** at the top.
2. Check the account and contact names Zoho is about to create.
3. Tick **Create a new Deal for this Account**.
4. Type the fee in **Amount**. It starts empty, even when the lead has a figure.
5. Replace the **Deal Name** with the student's name and class.
6. Choose a **Closing Date**, pick the stage, then press **Convert**.

![Zoho CRM Convert Lead page with the deal box ticked, 2900 typed as amount and the student named in Deal Name](https://bbusiness.online/wp-content/uploads/2026/12/zoho-crm-convert-lead-page-deal-amount-and-name.png)

*Amount starts empty and Deal Name starts as the school. Both were typed over here.*

For Ritika we accepted what Zoho offered and filled in only the closing date. The result was a deal called Saraswati Vidya Mandir with no amount in it.

![Zoho CRM deal named after a school with Expected Revenue empty and two notes in the related list](https://bbusiness.online/wp-content/uploads/2026/12/zoho-crm-deal-after-lead-conversion-without-amount.png)

*Two notes and both tasks came across. The fee did not.*

For Sharvil, the third student, we followed all six steps. That deal came out as “Sharvil Phadke, Class 10 Science” with 2,150 in the amount.

## Data lost in Zoho lead conversion when the account already exists

Ayaan goes to the same school as Ritika. When we converted that enquiry, Zoho noticed that the account already existed and asked what to do.

![Zoho CRM Convert Lead page saying a similar account already exists, with Add to existing Account and Create New Account options](https://bbusiness.online/wp-content/uploads/2026/12/zoho-crm-convert-lead-add-to-existing-account.png)

*Zoho asks only when the spelling matches an account you already have.*

**Add to existing Account** is the right choice. It keeps one school with all its students under it. The catch is that Zoho then leaves the school's record as it was. Ritika's subject and fee stayed there, and Ayaan's 1,700 and Maths were not written to any of the new records. No message told us so.

The match depends on spelling. Sharvil's enquiry had the school as Saraswati Vidyamandir, with the last two words joined. Zoho treated it as a new school and offered no choice, so the centre now has the same school twice. Before converting, search Accounts for the first word of the name. If the school is there under a slightly different spelling, correct the lead first.

The same thing will happen with any business where several customers share a company, such as a caterer with three contacts in one office.

## Where notes, open tasks and closed tasks go after Zoho lead conversion

This part went better than we expected. Nothing we had written or planned was lost.

- **With a deal:** Ritika's two notes moved to the deal. They can also be read from the contact and the account.
- **Without a deal:** Ayaan's note moved to the contact.
- **Open task:** “Collect January fee from Girish” kept its due date of 4 January and now points to the contact and the deal.
- **Finished task:** “Send batch timetable” came across too, and shows under Closed Activities.

Zoho's page on [converting leads](https://help.zoho.com/portal/en/kb/crm/sales-force-automation/leads/articles/convert-leads) gives the rule for open activities and for notes. It does not say what happens to finished ones, so we were glad to see ours arrive.

Since notes always travel, they are the safest place for details that have no proper field. We added one to Sharvil's lead before converting: subject, class, fee and the Sunday tests. It was waiting on the deal afterwards.

## Check Zoho lead conversion mapping before your first conversion

The place that decides all this is called Lead Conversion Mapping. There is a link to it on the right side of the Convert Lead page. You can also go to **Setup > Modules and Fields > Leads** and look for it there. Each lead field has three lists beside it, for Account, Contact and Deal.

![Zoho CRM Lead Conversion Mapping rows with Monthly Fee joined to Annual Revenue and None in the next two lists](https://bbusiness.online/wp-content/uploads/2026/12/zoho-crm-lead-conversion-mapping-monthly-fee-annual-revenue.png)

*The three lists in each row are Account, Contact and Deal, from left to right.*

Monthly Fee is joined to the account's Annual Revenue because that is what the field was before it got a new label. Renaming changes the word on the screen and leaves the route alone.

We opened the lists beside Monthly Fee to see what else it could be joined to:

- The **Contact** list offers only None, as a contact has no money field to receive it.
- The **Deal** list offers **Amount**, which is where a fee belongs.

Class and Parent Name do reach the contact, under Title and Skype ID. Zoho lets you rename default fields in other modules as well, so giving those two the same names in Contacts would save your staff some guessing.

Set this up before you convert anyone. Do not count on a later change to repair enquiries you have already converted.

## Find converted leads in Zoho CRM and read the old details

After conversion the enquiry leaves your normal lead lists. If you open its old link, Zoho says “Sorry, you cannot access the Lead” and shows only the new contact and account. It looks as if the original has been deleted. It has not.

1. Open **Leads** and click the three dots beside the view names.
2. Choose **Converted Leads** under Public Views.
3. Click the small icon at the right end of the heading row and open **Manage Columns**.
4. Tick the fields you are missing. We ticked Monthly Fee and Subject.
5. Press **Save**.

![Zoho CRM Converted Leads view listing three leads with Monthly Fee and Subject columns added](https://bbusiness.online/wp-content/uploads/2026/12/zoho-crm-converted-leads-view-monthly-fee-subject.png)

*Once the two columns were added, the missing 1,700 and Maths were there.*

There was Ayaan's 1,700, with Maths beside it. You can copy such values into a note or a deal by hand. With a handful of students this is quick work. With two hundred it is a lost weekend, which is a good reason to test one lead first.

The contact keeps a trail as well. Open its **Timeline** and you will see that it was created by converting a lead, with a **View Lead History** link. That is a list of events such as notes and tasks, so for field values the view above is the better place.

## When to convert a lead in Zoho CRM, and when to leave it as a lead

Convert when the person has said yes, or is close to it. For the tuition centre that means after the trial class, once the parent has agreed to the fee. Earlier than that, a lead is easier to live with: everything is on one page, under the names you chose.

If you keep only people and never use deals or accounts, you may not need to convert at all. Change the Lead Status and carry on. There is no prize for using every module.

Zoho also describes a Mass Convert option for many leads together. We could not find it in either of the Leads menus on our free account. Its help page says field mapping does not apply to mass conversion anyway, so for renamed fields one at a time is the safer way.

## Zoho CRM convert lead to contact: undo, deals and missing fields

### Can I convert a contact back to a lead in Zoho CRM?

No. Zoho's [leads FAQ](https://help.zoho.com/portal/en/kb/crm/faqs/sales-force-automation/lead-management/articles/faqs-on-leads-management) says a converted lead cannot be reverted. You would have to enter the person again in Leads. Try it first on one enquiry you typed in yourself.

### Is the lead deleted after conversion in Zoho CRM?

It leaves the usual lists and its page no longer opens, yet it stays in the Converted Leads view with its original values. Add columns to that view to read them.

### Do I have to create a deal when converting a Zoho lead?

No. The box is unticked when the page opens. Without a deal you get a contact and an account, and the notes sit on the contact. If there is a fee involved, though, the deal is the only one of the three with a proper amount field for it.

### Why is the parent's name under Skype ID after conversion?

Because that field was renamed only in Leads. The contact still has the original label. The name itself is safe.

### Can I convert a Zoho lead with no company name?

Company is compulsory on our Create Lead form, so every lead we converted had one, and we have no result to share for a blank one.

## How we tested lead conversion in Zoho CRM with student enquiries

We did this on 14 December in a Zoho CRM account on the free edition, using enquiries we typed in for a tuition centre in Pune. Three were converted: one with a deal and no amount, one without a deal into an existing school, and one with the deal filled in properly. We compared each new record with the lead it came from. Two more were taken as far as the Convert Lead page for the pictures.

We did not save any change in Lead Conversion Mapping, so we cannot say how Monthly Fee behaves once it is joined to Amount. Attachments, emails and paid plans were not part of this test either.
