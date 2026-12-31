<?php declare(strict_types=1);


namespace XoopsModules\Wgevents;

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * wgEvents module for xoops
 *
 * @copyright    2021 XOOPS Project (https://xoops.org)
 * @license      GPL 2.0 or later
 * @package      wgevents
 * @since        1.0.0
 * @min_xoops    2.5.11 Beta1
 * @author       Goffy - Wedega - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Interface  Constants
 */
interface Constants
{
    // Constants for tables
    public const int TABLE_EVENTS             = 1;
    public const int TABLE_CATEGORIES         = 2;
    public const int TABLE_REGISTRATIONS      = 3;
    public const int TABLE_QUESTIONS          = 4;
    public const int TABLE_ANSWERS            = 5;
    public const int TABLE_TEXTBLOCKS         = 6;
    public const int TABLE_FIELDS             = 7;
    public const int TABLE_REGISTRATIONS_HIST = 8;
    public const int TABLE_ANSWERS_HIST       = 9;

    // Constants for status
    public const int STATUS_NONE       = 0;
    public const int STATUS_OFFLINE    = 1;
    public const int STATUS_SUBMITTED  = 2;
    public const int STATUS_ONLINE     = 3;
    public const int STATUS_VERIFIED   = 4;
    public const int STATUS_APPROVED   = 5;
    public const int STATUS_LOCKED     = 6;
    public const int STATUS_CANCELED   = 7;
    public const int STATUS_PENDING    = 8;
    public const int STATUS_PROCESSING = 9;
    public const int STATUS_DONE       = 10;

    // Constants for permissions
    public const int PERM_GLOBAL_NONE             = 0;
    public const int PERM_GLOBAL_VIEW             = 1;
    public const int PERM_GLOBAL_SUBMIT           = 2;
    public const int PERM_GLOBAL_APPROVE          = 3;
    public const int PERM_EVENTS_VIEW             = 4;
    public const int PERM_EVENTS_SUBMIT           = 5;
    public const int PERM_EVENTS_APPROVE          = 6;
    public const int PERM_EVENTS_APPROVE_AUTO     = 7;
    public const int PERM_REGISTRATIONS_AUTOVERIF = 8;
    public const int PERM_REGISTRATIONS_SUBMIT    = 9;

    // Constants for question types
    public const int FIELD_NONE       = 0;
    public const int FIELD_LABEL      = 1;
    public const int FIELD_TEXTBOX    = 2;
    public const int FIELD_TEXTAREA   = 3;
    public const int FIELD_RADIO      = 4;
    public const int FIELD_RADIOYN    = 5;
    public const int FIELD_SELECTBOX  = 6;
    public const int FIELD_COMBOBOX   = 7;
    public const int FIELD_CHECKBOX   = 8;
    public const int FIELD_DATE       = 9;
    public const int FIELD_DATETIME   = 10;
    public const int FIELD_NAME       = 11;
    public const int FIELD_EMAIL      = 12;
    public const int FIELD_COUNTRY    = 13;
    public const int FIELD_TEXTEDITOR = 14;

    // Constants for salutation
    public const int SALUTATION_NONE  = 0;
    public const int SALUTATION_MEN   = 1;
    public const int SALUTATION_WOMEN = 2;

    // Constants for financial
    public const int FINANCIAL_UNPAID = 0;
    public const int FINANCIAL_PAID   = 1;

    // Constants for mail sending
    // must fit with class/Task.php getMailNotificationText
    public const int MAIL_REG_CONFIRM_IN      = 1;
    public const int MAIL_REG_CONFIRM_OUT     = 2;
    public const int MAIL_REG_CONFIRM_MODIFY  = 3;
    public const int MAIL_REG_NOTIFY_IN       = 4;
    public const int MAIL_REG_NOTIFY_OUT      = 5;
    public const int MAIL_REG_NOTIFY_MODIFY   = 6;
    public const int MAIL_EVENT_NOTIFY_ALL    = 7;
    public const int MAIL_EVENT_NOTIFY_MODIFY = 8;
    public const int MAIL_REG_NOTIFY_CANCEL   = 9;
    public const int MAIL_REG_CONFIRM_CANCEL  = 10;

    // constants for accounts
    public const int ACCOUNT_TYPE_VAL_PHP_MAIL     = 1;
    public const int ACCOUNT_TYPE_VAL_PHP_SENDMAIL = 2;
    public const int ACCOUNT_TYPE_VAL_POP3         = 3;
    public const int ACCOUNT_TYPE_VAL_SMTP         = 4;
    public const int ACCOUNT_TYPE_VAL_GMAIL        = 5;

    // Constants for financial
    public const int TEXTBLOCK_CLASS_PRIVATE = 0;
    public const int TEXTBLOCK_CLASS_PUBLIC  = 1;

    // Constants for category types
    public const int CATEGORY_TYPE_BOTH = 0;
    public const int CATEGORY_TYPE_MAIN = 1;
    public const int CATEGORY_TYPE_SUB  = 2;

    // Constants for day names types
    public const int DAYNAME_NONE       = 0;
    public const int DAYNAME_SHORT      = 1;
    public const int DAYNAME_SHORTDOT   = 2;
    public const int DAYNAME_SHORTCOMMA = 3;
    public const int DAYNAME_LONG       = 4;

    // Constants for progress bar for event registrations
    public const int REGPROCESSBAR_NONE = 0;
    public const int REGPROCESSBAR_PI   = 1;
    public const int REGPROCESSBAR_TB   = 2;

    // Constants for logging
    public const int LOG_NONE    = 0;
    public const int LOG_SIMPLE  = 1;
    public const int LOG_DETAILS = 2;
    // Constants for fee types
    public const int FEETYPE_DECLARED = 0;
    public const int FEETYPE_FREE     = 1;
    public const int FEETYPE_NONDECL  = 2;

}
