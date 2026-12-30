<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Hebrew strings.
 *
 * @package    local_accesscontrol
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'בקרת גישה לקורסי חובה';
$string['coursesettings'] = 'הגדרת קורס חובה';
$string['mandatory'] = 'קורס חובה';
$string['mandatory_help'] = 'כאשר האפשרות מסומנת, הקורס משתתף במנגנון בדיקת ההשלמה של קורסי חובה.';
$string['deadline'] = 'מועד אחרון להשלמה';
$string['deadline_help'] = 'עד למועד זה הלומד יכול לעבוד במערכת כרגיל. לאחר המועד, משתמש רשום שלא השלים את הקורס עשוי להיחסם מקורסים רגילים.';
$string['blockenabled'] = 'הפעלת חסימה לאחר המועד';
$string['blockenabled_help'] = 'מאפשר לשמור את הגדרת החובה בלי לאכוף חסימה עד שהאפשרות מופעלת.';
$string['exemptions'] = 'החרגת אוכלוסייה';
$string['exemptmiluim'] = 'החרגת אוכלוסיית מילואים';
$string['exemptmiluim_help'] = 'אם האפשרות מופעלת, משתמשים שבשדה קבוצות השיוך שלהם מופיעה מילת המילואים שהוגדרה לא ייחסמו בגלל קורס זה.';
$string['exemptnifrad'] = 'החרגת כיתה נפרדת';
$string['exemptnifrad_help'] = 'אם האפשרות מופעלת, משתמשים שבשדה הכיתה שלהם מופיעה המילה שהוגדרה לא ייחסמו בגלל קורס זה.';
$string['completionwarning'] = 'לא הוגדרו תנאי השלמת קורס. לא ניתן להפעיל חסימה עד שיוגדרו תנאי השלמה.';
$string['errordeadlinerequired'] = 'יש לקבוע מועד אחרון להשלמה כאשר החסימה מופעלת.';
$string['errorcompletionrequired'] = 'לא ניתן להפעיל חסימה לפני הגדרת תנאי השלמת קורס.';
$string['settingssaved'] = 'הגדרות קורס החובה נשמרו.';
$string['statusheading'] = 'מצב נוכחי';
$string['statusactive'] = 'הגדרת החובה פעילה כעת';
$string['notset'] = 'לא הוגדר';
$string['enrolledcount'] = 'משתמשים רשומים לקורס';
$string['completedcount'] = 'משתמשים שהשלימו את הקורס';
$string['blockingcount'] = 'משתמשים שעבורם הקורס גורם כרגע לחסימה';
$string['viewreport'] = 'הצגת דוח משתמשים';
$string['reporttitle'] = 'דוח קורס חובה';
$string['completed'] = 'הושלם';
$string['exemption'] = 'החרגה';
$string['causingblock'] = 'גורם כרגע לחסימה';
$string['nousers'] = 'לא נמצאו משתמשים רשומים.';
$string['exemptrole'] = 'תפקיד מוחרג';
$string['accessblocked'] = 'הגישה לקורס זה חסומה עד להשלמת קורסי החובה.';
$string['defaultbannermessage'] = 'לא ביצעת את לומדות החובה ולכן תכני המודל חסומים בעבורך.';
$string['enabled'] = 'הפעלת התוסף';
$string['enabled_desc'] = 'כאשר התוסף כבוי, אף לומד אינו נחסם.';
$string['dashboardurl'] = 'כתובת ה־Dashboard';
$string['dashboardurl_desc'] = 'לומדים חסומים יופנו לכתובת זו. אם השדה ריק, תישמר ההפניה אל /my/.';
$string['bannermessage'] = 'הודעת חסימה ב־Dashboard';
$string['bannermessage_desc'] = 'הודעה אדומה שתוצג בתחתית ה־Dashboard, צמודה לפוטר, כל עוד הלומד חסום.';
$string['exemptionheading_desc'] = 'שמות קצרים של שדות פרופיל ומילות מפתח להחרגה אוטומטית. מרצה יכול להפעיל או לבטל כל החרגה ברמת הקורס.';
$string['miluimfield'] = 'שם קצר של שדה קבוצות שיוך';
$string['miluimfield_desc'] = 'השם הקצר של שדה הפרופיל קבוצות שיוך. ברירת המחדל היא realation_group.';
$string['miluimkeyword'] = 'מילת מפתח למילואים';
$string['miluimkeyword_desc'] = 'אם ערך שדה הפרופיל כולל מילה זו, המשתמש תואם להחרגת המילואים.';
$string['nifradfield'] = 'שם קצר של שדה כיתה';
$string['nifradfield_desc'] = 'השם הקצר של שדה הפרופיל כיתה.';
$string['nifradkeyword'] = 'מילת מפתח לכיתה נפרדת';
$string['nifradkeyword_desc'] = 'אם שדה הכיתה כולל מילה זו, המשתמש תואם להחרגת הכיתה הנפרדת.';
$string['exemptroles'] = 'תפקידים המוחרגים מחסימה';
$string['exemptroles_desc'] = 'שמות קצרים של תפקידים, מופרדים בפסיקים. משתמש עם אחד מתפקידים אלה לא ייחסם.';
$string['privacy:metadata'] = 'התוסף שומר הגדרות חובה ברמת הקורס בלבד. החלטות החסימה מחושבות מנתוני רישום, השלמה ופרופיל של Moodle.';
$string['eventcourse_settings_updated'] = 'הגדרות קורס חובה עודכנו';
$string['eventaccess_blocked'] = 'גישה לקורס נחסמה';
$string['accesscontrol:view'] = 'צפייה בהגדרת קורס חובה';
$string['accesscontrol:manage'] = 'ניהול הגדרת קורס חובה';
$string['accesscontrol:viewreport'] = 'צפייה בדוח משתמשים חסומים';
$string['accesscontrol:bypass'] = 'עקיפת חסימת קורסי חובה';
