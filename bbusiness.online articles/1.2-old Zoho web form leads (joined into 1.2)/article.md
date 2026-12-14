---
article: 1.2-old
state: old copy, do not publish
title: "Zoho Web Form Leads Not Showing in Leads: They Are Waiting in Approve Leads"
slug: zoho-web-form-leads-not-showing-approve-leads
seo_title: "Zoho Web Form Leads Not Showing? Check Approve Leads"
seo_description: "Zoho web form leads not showing in your list? See how to find them in Approve Leads, approve them and stop new website enquiries from waiting."
focus_keyword: zoho web form leads not showing
---

# Zoho Web Form Leads Not Showing in Leads: They Are Waiting in Approve Leads

When Zoho web form leads are not showing in your Leads list, the form has often done its job. The visitor saw the thank-you message, Zoho counted the submission, and the enquiry is sitting on a separate page called Approve Leads. Nothing in the normal list tells you it is there.

We connected a quote form for a Pune tile supplier to the CRM, sent two requests through it and followed them. Both got the thank-you message. Neither reached the Leads list until somebody pressed Approve.

**Quick answer:** open Leads, click the three dots at the top right, choose **Approve Leads**, tick the request and press **Approve**. To stop the wait on future enquiries, edit the form under Setup > Channels > Webforms and clear **Request for Approval**.

## Zoho web form leads not showing: compare submissions with leads first

Before you touch the website, find out which side is at fault. Go to Setup, then Channels, then Webforms. Each form has a row with two figures side by side: Submissions and Leads.

![Zoho web form leads not showing, with 2 submissions out of 4 visits beside 0 leads for a tile quote form](images/web-form-two-submissions-zero-leads.png)

*Two people sent the form. The Leads figure beside them is still zero.*

Our form had four visits, two submissions and no leads. That one row settles the argument between you and whoever built the site. The page works, the code works, and Zoho received both people. The enquiries stopped inside the CRM.

| What the Webforms row shows | Where the problem is | Go to |
| --- | --- | --- |
| Submissions rising, Leads at zero | Inside the CRM, at the approval step | Approve Leads |
| Visits rising, Submissions at zero | On the web page, usually the form code | The WordPress section below |
| Everything at zero | The page is not loading this form | Check that the right form is embedded |
| Both figures rising, list still looks empty | Your list view is hiding them | Switch to All Leads |

## Open Approve Leads from the three dots in your Leads list

The page is easy to miss because it is not a tab or a list view. It is inside the menu of bulk actions, between Mass Email and Deduplicate Leads.

1. Open **Leads**.
2. Click the three dots beside the Create Lead button.
3. Choose **Approve Leads**.

![Approve Leads in Zoho CRM marked in the three dots menu, while the leads list still shows 8 records](images/leads-list-approve-leads-menu-missing-form-leads.png)

*Approve Leads is in the three dots menu. The list still counts 8 records.*

Look at the total at the bottom of that screen. The saved view collects phone numbers starting with 020, the Pune code. It still said 8 after both requests, although one of them carried an 020 number and belonged there. A filtered list cannot show a lead that has not been let in yet.

## Unique, Duplicate or Invalid: read the right approval list

The Lead Approval page opens with two dropdowns. The second one matters. It starts on **Unique Leads** and also offers **Duplicate Leads** and **Leads with invalid entries**. If the first list is empty, check the other two before deciding the enquiry is lost.

![Zoho Approve Leads page listing two web form leads under Unique Leads, one with call after 6 pm as its phone](images/web-form-requests-held-in-lead-approval.png)

*Both requests are under Unique Leads, even the one with words in the phone box.*

Both of our requests were under Unique Leads, including the one where the visitor typed “call after 6 pm” in the phone box. Zoho's help page explains the difference: [a validation rule is what sends a record to invalid entries](https://help.zoho.com/portal/en/kb/crm/troubleshooting/articles/troubleshooting-webforms). Our account had no such rule on Phone, so the words were accepted as they were.

| Approval list | Why an enquiry lands there | What to do |
| --- | --- | --- |
| Unique Leads | The form has Request for Approval switched on | Approve it, or switch the setting off |
| Duplicate Leads | A field marked as unique already holds the same value | Compare it with the existing lead first |
| Leads with invalid entries | The entry breaks a validation rule you created | Correct the value, or loosen the rule |

There is one catch in the second row. The same help page says duplicates on a unique field go to approval even when lead approval is disabled. Turning the setting off does not mean you can forget the page. The [edition table](https://www.zoho.com/crm/complete-feature-list.html) lists no unique fields for the free plan, so a free account is mostly concerned with the first row.

## Approve one web form lead and check that it reached the list

Tick the box beside the request and press **Approve** under the table. We approved the home stay and left the snack shop waiting, to see exactly what changes.

![Approved Zoho web form lead in the first row of the leads list, with a 14 December task tag and 9 total records](images/leads-list-after-web-form-lead-approved.png)

*After one approval the total moves from 8 to 9, and the new lead has its task tag.*

The list went from 8 to 9 at once, and the 020 number placed the lead in the Pune view without any sorting. Three details are worth knowing before you approve a long queue:

- **Created Time keeps the original moment.** Our lead shows 09:03 PM, when the visitor sent the form, not 09:09 PM, when it was approved. Sort by Created Time and a lead approved today can appear far down the list.
- **Lead Source was empty.** Zoho did not fill it in for us. If you want to count website enquiries later, set that field on the form.
- **The first name was blank.** The form asked only for a last name, because that is the one Zoho insists on. Add First Name if your team greets people by it.

## Stop new website enquiries from waiting for approval

Approval is a choice made when the form was built. Zoho's setup guide says that if Request for Approval is not selected, [records are added directly to the module](https://help.zoho.com/portal/en/kb/crm/connect-with-customers/webforms/articles/set-up-web-forms).

1. Approve everything already waiting.
2. Go to **Setup > Channels > Webforms** and open the form.
3. Move to the form details step and clear **Request for Approval**.
4. Save, then copy the fresh form code to your website. Zoho says changes to a form need the newly generated code.
5. Send one request yourself and look for it in All Leads.

Should you switch it off? For a shop with a few enquiries a day, yes. A customer asking for a price will have called someone else by the time a weekly check happens. Keep approval on if the form attracts junk, and give one named person the job of clearing the page every morning.

## The WordPress fault that looks the same but never reaches approval

We met a second problem on the way, and it deserves its own warning. On the first attempt the visitor pressed Submit, the page reloaded, and no thank-you message appeared. Approve Leads was empty too.

The cause was the website. Zoho's form code contains a script that uses two ampersands together. WordPress rewrote them when it displayed the page:

```
Zoho's code:          &&
What WordPress sent:  &#038;&#038;
```

A browser cannot run the second version, so the whole script stopped and the form sent its answers back to the website instead of to Zoho. To check yours, open the page, view its source and search for `#038;#038;` or `&#038;&#038;` near the form. If you find it, the script needs to be loaded in a way WordPress does not rewrite. Loading the script from an encoded source, so there were no ampersands left to rewrite, fixed ours. After that, the same form showed the thank-you message and both requests arrived.

## Still no lead? Four other settings to check

- **Form location address.** Zoho accepts the form only from the address you entered, and its help page warns that even http in place of https can cause trouble.
- **Double opt-in.** If it is on, the record arrives only after the visitor confirms by email. Many never do.
- **Spam detection.** Entries above the spam threshold are held for a manual look.
- **The list view itself.** Choose All Leads, or search for the last name, before blaming the form.

The account used here was in its 15-day trial when these screens were taken. The free plan keeps one web form each for Leads and Contacts, so a small shop should plan one good enquiry form instead of several.

## Questions about missing web form leads

### Why did the customer get a thank-you message if the lead is not in Zoho?

The message only confirms that Zoho received the form. It appears before approval, so the visitor has no idea that the enquiry is being held. Check Approve Leads under the three dots in the Leads tab.

### Does Zoho delete leads that nobody approves?

We found no time limit in the two help pages linked here, and our second request stayed in the queue after the first was approved. The Delete button sits right beside Approve, though, so read the ticked rows before you press either one.

### Will turning off approval release the leads already waiting?

Do not count on it. We have not tested it, and the setting is described as applying to records coming through the form. Approve the waiting ones first, then change the form.

### Can I approve several web form leads together?

Yes. The table has a tick box for each row and one in the heading for the whole page. Change the rows per page at the bottom if the queue is long, and check for junk before approving everything.

---

## SEO details

| Field | Value |
| --- | --- |
| SEO title | Zoho Web Form Leads Not Showing? Check Approve Leads |
| Meta description | Zoho web form leads not showing in your list? See how to find them in Approve Leads, approve them and stop new website enquiries from waiting. |
| URL slug | zoho-web-form-leads-not-showing-approve-leads |
| Focus keyword | zoho web form leads not showing |
| Post title (H1) | Zoho Web Form Leads Not Showing in Leads: They Are Waiting in Approve Leads |
| Status | old copy, do not publish |

## Image SEO

| Image | Title | Alt text | Caption | Description |
| --- | --- | --- | --- | --- |
| ![](images/web-form-two-submissions-zero-leads.png) | Zoho web form leads not showing: 2 submissions, 0 leads | Zoho web form leads not showing, with 2 submissions out of 4 visits beside 0 leads for a tile quote form | Two people sent the form. The Leads figure beside them is still zero. | The Webforms page for a quote form whose Zoho web form leads are not showing. Both submissions are held at the approval step. |
| ![](images/leads-list-approve-leads-menu-missing-form-leads.png) | Approve Leads in the Zoho CRM three dots menu | Approve Leads in Zoho CRM marked in the three dots menu, while the leads list still shows 8 records | Approve Leads is in the three dots menu. The list still counts 8 records. | Where to look when Zoho web form leads are not showing: the Approve Leads option in the actions menu of the Leads list. |
| ![](images/web-form-requests-held-in-lead-approval.png) | Zoho Approve Leads page with held web form leads | Zoho Approve Leads page listing two web form leads under Unique Leads, one with call after 6 pm as its phone | Both requests are under Unique Leads, even the one with words in the phone box. | The Lead Approval page holding two web form leads that are not showing in the Leads module until they are approved. |
| ![](images/leads-list-after-web-form-lead-approved.png) | Zoho web form lead in the list after approval | Approved Zoho web form lead in the first row of the leads list, with a 14 December task tag and 9 total records | After one approval the total moves from 8 to 9, and the new lead has its task tag. | The leads list after Approve Leads was used. The Zoho web form lead that was not showing is now the first row. |
