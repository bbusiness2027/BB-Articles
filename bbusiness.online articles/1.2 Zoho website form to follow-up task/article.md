---
article: 1.2
state: published
title: "Zoho CRM Workflow Not Triggering or Web Form Leads Not Showing: Every Place a Website Enquiry Gets Stuck"
slug: zoho-crm-workflow-not-triggering-web-form-leads-approval
seo_title: "Zoho CRM Workflow Not Triggering on Web Form Leads"
seo_description: "Zoho CRM workflow not triggering or web form leads not showing? Follow one website enquiry step by step and find the point where yours gets stuck."
focus_keyword: zoho crm workflow not triggering
---

# Zoho CRM Workflow Not Triggering or Web Form Leads Not Showing: Every Place a Website Enquiry Gets Stuck

Zoho CRM workflow not triggering, web form leads not showing, no call-back task for a customer who wrote yesterday: these look like three faults. In our account they were one enquiry stopped at one step.

We built a quote form for a tile supplier in Pune, placed it on a WordPress page and followed each request from the Submit button to the follow-up task. It got stuck in two places on the way. This page goes through the whole route in order, so you can find the point where yours stops.

**Quick answer:** open **Leads**, click the three dots at the top right and choose **Approve Leads**. If the enquiry is there, approve it. The lead appears in the list and the workflow runs in the same minute. To stop the wait, clear **Request for Approval** in the form’s settings.

## Find where your web form lead stopped before changing the workflow

Two pages tell you almost everything. The first is **Setup > Channels > Webforms**, where each form has a row with its visits, submissions and leads. The second is **Approve Leads**, in the three dots menu of the Leads tab. Open both and match what you see with this table.

| What you see | Where the enquiry stopped | Section to read |
| --- | --- | --- |
| Visits go up, submissions stay at zero | On the website | The form does not submit |
| Submissions go up, leads stay at zero | At the approval step | Web form leads not showing |
| The lead is in the list but has no task | In the workflow rule | Approved, but still no task |
| The task exists but nobody called | With the person it was given to | Check the task owner |
| Both figures rise, but your list looks empty | In the list view | Switch to All Leads |

Our form showed two submissions and no leads. That one row ends the argument between the shop owner and whoever built the website.

![Zoho web form leads not showing, with 2 submissions out of 4 visits beside 0 leads for a tile quote form](images/web-form-two-submissions-zero-leads.png)

*Two people sent the form. The Leads figure beside them is still zero.*

## The form does not submit: check what WordPress did to Zoho’s script

Our first attempt failed before it reached Zoho. The visitor pressed Submit, the page reloaded, and no thank-you message came. Approve Leads was empty too.

The fault was on the website. Zoho’s form code has a script that uses two ampersands together. WordPress rewrote them when it displayed the page:

```
Zoho's code:          &&
What WordPress sent:  &#038;&#038;
```

A browser cannot run the second version. The whole script stopped, and the form sent its answers back to the website instead of to Zoho.

To check yours, open the page, view its source and search for `#038;` near the form. If you find it, the script has to be loaded in a way that WordPress does not rewrite. We loaded it from an encoded source, so there were no ampersands left to change. After that the same form showed the thank-you message, and both requests arrived.

Two settings in Zoho can also stop a form at this stage:

- **Form location address.** Zoho accepts the form only from the address you entered. Its help page warns that even http in place of https can cause trouble.
- **Double opt-in.** If this is on, the record arrives only after the visitor confirms by email. Many never do.

## Web form leads not showing in the list: open Approve Leads

Both visitors saw the thank-you message, and Zoho counted both. The Leads list still had neither of them. They were on a page called Approve Leads, and nothing in the normal list tells you that it has something in it.

It is easy to miss because it is not a tab. You reach it through the three dots beside the Create Lead button, between Mass Email and Deduplicate Leads.

![Approve Leads in Zoho CRM marked in the three dots menu, while the leads list still shows 8 records](images/leads-list-approve-leads-menu-missing-form-leads.png)

*Approve Leads is in the three dots menu. The list still counts 8 records.*

Look at the total at the bottom of that screen. This saved list collects phone numbers that start with 020, the Pune code. It still said 8, although one of the new requests had an 020 number. A list cannot show a lead that has not been let in yet.

### Unique, duplicate or invalid: check all three lists

The page opens on **Unique Leads**. The dropdown beside it also has **Duplicate Leads** and **Leads with invalid entries**. If the first list is empty, look at the other two before you decide that the enquiry is lost.

![Zoho Approve Leads page listing two web form leads under Unique Leads, one with call after 6 pm as its phone](images/web-form-requests-held-in-lead-approval.png)

*Both requests are under Unique Leads, even the one with words in the phone box.*

| Approval list | Why the enquiry is there | What to do |
| --- | --- | --- |
| Unique Leads | Request for Approval is on in the form | Approve it, or switch the setting off |
| Duplicate Leads | A field marked as unique already has the same value | Compare it with the lead you have |
| Leads with invalid entries | It breaks a validation rule that you made | Correct the value, or change the rule |

One visitor had typed “call after 6 pm” in the phone box. Zoho still placed it under Unique Leads, because our account had no rule for the Phone field.

Zoho’s [web form help page](https://help.zoho.com/portal/en/kb/crm/troubleshooting/articles/troubleshooting-webforms) adds one catch. Duplicates on a unique field go to approval even when approval is switched off. On the free plan this matters less, because unique fields are not included.

## Zoho CRM workflow not triggering: the rule is waiting for approval

Our rule is called Call New Quote Request. When a lead is created, it gives the owner a task, “Call back and take tile measurements”, due the next day. It applies to all leads, so there is no condition that could fail.

![Zoho CRM workflow not triggering although the rule is active for all leads and runs when a lead is created](images/workflow-rule-runs-when-lead-is-created.webp)

*The rule is active and has no condition to fail. It is waiting for a lead to be created.*

The rule was active. Two requests had come in. There was no task for either of them.

Zoho explains this on the same help page: a workflow does not run while a record is waiting for approval. The rule page gives no hint of it. It simply says the rule is active, which is true.

So if your missing customer is in Approve Leads, leave the workflow alone. The rule is not at fault, and editing it can create a second problem.

## Approve the lead and watch the task appear

We ticked one request, pressed **Approve** and left the other one waiting, to see exactly what changes.

![Approved Zoho web form lead in the first row of the leads list, with a 14 December task tag and 9 total records](images/leads-list-after-web-form-lead-approved.png)

*After one approval the total moves from 8 to 9, and the new lead has its task tag.*

The list went from 8 to 9 at once. Then we opened the lead and clicked **Timeline**.

![Zoho CRM workflow task at 09:09 PM after approval, above the web form lead submitted at 09:03 PM](images/lead-timeline-task-created-after-approval.png)

*The form came in at 09:03 PM. The workflow made its task at 09:09 PM, when the lead was approved.*

Read it from the bottom. The form was sent at 09:03 PM. The task was made at 09:09 PM, the minute we approved the lead, and the line names the workflow rule. For the six minutes in between, no rule in the account could see this customer.

Six minutes did no harm. A weekend would. Three details are worth knowing before you approve a long queue:

- **Created Time keeps the original moment.** Our lead shows 09:03 PM, when the form was sent. Sort by Created Time and a lead approved today can be far down the list.
- **Lead Source was empty.** If you want to count website enquiries later, set this field on the form.
- **First Name was blank.** The form asked only for the last name, because Zoho insists on that one. Add First Name if your staff greet people by it.

## Approved, but still no task: five checks for the workflow rule

Once approval is out of the way, go through these in order.

1. **Is the rule active?** The switch is in the Status column of the Workflow Rules list.
2. **Is it on the right module?** A rule on Deals never sees a new lead.
3. **Does it run on create or on edit?** An edit rule ignores a new enquiry until somebody changes it.
4. **Does the condition match what people type?** A rule that looks for Pune will skip “Poona”. Use “contains”, or give customers a list to choose from.
5. **Was the lead there before the rule?** A create rule does not go back to older leads. Add those tasks by hand.

Change one thing at a time and send a new request after each change. If you alter the form, the rule and the condition together, you will not know which one fixed it.

There is a quick test for the whole question. Type a lead in by hand. If it gets its task at once and a website lead does not, look at approval. If neither gets one, look at the rule.

## Stop web form leads from waiting, or give one person the queue

Approval is a choice made when the form was built. There are two sensible ways to run it.

| Your enquiries | Setting | What it costs you |
| --- | --- | --- |
| A few a day, mostly real customers | Request for Approval off | Some junk leads, each with a task to close |
| Many, with a lot of spam | Request for Approval on, one person clears it daily | Every task starts late by as long as approval takes |

For most small shops, switch it off. A customer asking for a price will have called someone else by the time a weekly check happens.

1. Approve everything that is already waiting.
2. Go to **Setup > Channels > Webforms** and open the form.
3. Move to the form details step and clear **Request for Approval**.
4. Save, then copy the new form code to your website. Zoho says changes to a form need the newly generated code.
5. Send one request yourself. The lead and its task should appear together.

Zoho’s [web form setup guide](https://help.zoho.com/portal/en/kb/crm/connect-with-customers/webforms/articles/set-up-web-forms) says records then go directly to the module.

If you keep approval on, be careful with the thank-you message. Ours promised a call within one working day, and nothing in the CRM was counting the hours until approval.

## What the free plan allows for web forms and workflow rules

Some limits look like faults. These figures are from Zoho’s [edition table](https://www.zoho.com/crm/complete-feature-list.html):

| Item | Free plan | What it means for a shop |
| --- | --- | --- |
| Web forms | 1 for Leads and 1 for Contacts | Plan one good enquiry form |
| Workflow rules | 10 for each module, 5 of them active | Enough for calls and quote reminders |
| What a rule can do | Add a task, or send an email notification | It cannot change a field |
| Assigning leads by rule | Not included | Choose the lead owner on the form, or change it by hand |

A new account starts on a 15-day trial that shows many more actions. Our screens were taken during it, but we used a task only, because a free account keeps that. If your rule changed a field and stopped when the trial ended, the plan is the likely reason, not approval.

## Questions about web form leads and workflows

### Why did the customer get a thank-you message if the lead is not in Zoho?

The message only confirms that Zoho received the form. It appears before approval, so the visitor has no idea that the enquiry is being held. Look in Approve Leads under the three dots.

### Will turning off approval release the leads already waiting?

Do not count on it. We have not tested it, and Zoho describes the setting for records that come through the form. Approve the waiting ones first, then change the form.

### Does Zoho delete leads that nobody approves?

We found no time limit in the two help pages linked here, and our second request stayed in the queue after the first was approved. The Delete button sits right beside Approve, so read the ticked rows before you press either one.

### Should I add a second rule that runs on edit?

Not for this problem. An enquiry waiting for approval is not in Leads, so an edit rule cannot reach it either. You could also end up with two tasks for the same customer once the lead is approved.

### Is the task’s due date counted from the form or from the approval?

Ours was set to one day after the trigger, and the task was created at approval. Both fell on the same evening, so our test cannot separate them. Check the first lead you approve on a later day before you rely on the date.

---

## SEO details

| Field | Value |
| --- | --- |
| SEO title | Zoho CRM Workflow Not Triggering on Web Form Leads |
| Meta description | Zoho CRM workflow not triggering or web form leads not showing? Follow one website enquiry step by step and find the point where yours gets stuck. |
| URL slug | zoho-crm-workflow-not-triggering-web-form-leads-approval |
| Focus keyword | zoho crm workflow not triggering |
| Post title (H1) | Zoho CRM Workflow Not Triggering or Web Form Leads Not Showing: Every Place a Website Enquiry Gets Stuck |
| Status | published |

## Image SEO

| Image | Title | Alt text | Caption | Description |
| --- | --- | --- | --- | --- |
| ![](images/web-form-two-submissions-zero-leads.png) | Zoho web form leads not showing: 2 submissions, 0 leads | Zoho web form leads not showing, with 2 submissions out of 4 visits beside 0 leads for a tile quote form | Two people sent the form. The Leads figure beside them is still zero. | The Webforms page for a quote form whose Zoho web form leads are not showing. Both submissions are held at the approval step. |
| ![](images/leads-list-approve-leads-menu-missing-form-leads.png) | Approve Leads in the Zoho CRM three dots menu | Approve Leads in Zoho CRM marked in the three dots menu, while the leads list still shows 8 records | Approve Leads is in the three dots menu. The list still counts 8 records. | Where to look when Zoho web form leads are not showing: the Approve Leads option in the actions menu of the Leads list. |
| ![](images/web-form-requests-held-in-lead-approval.png) | Zoho Approve Leads page with held web form leads | Zoho Approve Leads page listing two web form leads under Unique Leads, one with call after 6 pm as its phone | Both requests are under Unique Leads, even the one with words in the phone box. | The Lead Approval page holding two web form leads that are not showing in the Leads module until they are approved. |
| ![](images/workflow-rule-runs-when-lead-is-created.webp) | Zoho CRM workflow not triggering: rule set to lead created | Zoho CRM workflow not triggering although the rule is active for all leads and runs when a lead is created | The rule is active and has no condition to fail. It is waiting for a lead to be created. | An active rule behind a Zoho CRM workflow not triggering on web form leads. It runs on lead creation and assigns a call-back task. |
| ![](images/leads-list-after-web-form-lead-approved.png) | Zoho web form lead in the list after approval | Approved Zoho web form lead in the first row of the leads list, with a 14 December task tag and 9 total records | After one approval the total moves from 8 to 9, and the new lead has its task tag. | The leads list after Approve Leads was used. The Zoho web form lead that was not showing is now the first row. |
| ![](images/lead-timeline-task-created-after-approval.png) | Zoho CRM workflow task created after web form approval | Zoho CRM workflow task at 09:09 PM after approval, above the web form lead submitted at 09:03 PM | The form came in at 09:03 PM. The workflow made its task at 09:09 PM, when the lead was approved. | The lead timeline that explains a Zoho CRM workflow not triggering: the web form lead waited six minutes for approval before its task was made. |
