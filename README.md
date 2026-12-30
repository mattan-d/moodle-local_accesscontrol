# local_accesscontrol

Moodle local plugin that blocks learners from regular courses until overdue mandatory courses are completed.

## Behaviour

- Teachers configure a course as mandatory from the course administration menu.
- A completion deadline and an optional blocking switch can be saved per course.
- After the deadline, enrolled learners who have not completed the course according to Moodle course completion are blocked from regular courses.
- Blocked learners can still open the dashboard and any mandatory course they are enrolled in.
- Attempts to open a regular course, including direct activity URLs, redirect to the dashboard.
- A red banner is fixed to the dashboard footer while the block is active.
- The block lifts automatically when no overdue incomplete mandatory course remains.

## Exemptions

- Site administrators and configured teaching/management roles are not blocked.
- Per course, teachers can exempt users whose affiliation field (`realation_group` / קבוצות שיוך) contains the reserve-duty keyword, and users whose class field matches the separate-class keyword.

## Requirements

- Moodle 4.5 or later
- Course completion enabled on each mandatory course before blocking can be turned on

## הגדרת קורס חובה — מדריך למרצה

התוסף מוודא שלומדים משלימים קורס חובה עד למועד שנקבע. אחרי שהמועד עובר, לומד שעדיין לא השלים את הקורס יכול להיכנס ל־Dashboard ולקורסי החובה שלו, אך לא לקורסים רגילים. החסימה יורדת מעצמה ברגע שאין לו עוד קורס חובה שעבר את המועד ולא הושלם.

### לפני ההגדרה

בקורס צריכים להיות מוגדרים **תנאי השלמת קורס**. בלי זה אי אפשר להפעיל את החסימה.

1. היכנסו לקורס.
2. פתחו **ניהול הקורס** ואז **תנאי השלמת קורס**.
3. הגדירו לפחות תנאי אחד להשלמה, למשל פעילות, ציון או סימון ידני.
4. שמרו.

### פתיחת ההגדרה

1. היכנסו לקורס.
2. פתחו **ניהול הקורס**.
3. בחרו **הגדרת קורס חובה**.

### השדות

| שדה | מה לבחור |
|---|---|
| **קורס חובה** | **כן**, כדי שהקורס ייכלל בבדיקה. **לא** מבטל את השתתפות הקורס בחסימה. |
| **מועד אחרון להשלמה** | התאריך והשעה שאחריהם נבדקת ההשלמה. עד המועד הלומד עובד במערכת כרגיל. |
| **הפעלת חסימה לאחר המועד** | **כן** כדי שהחסימה תיאכף אחרי המועד. **לא** שומר את ההגדרה בלי לחסום. |
| **החרגת אוכלוסיית מילואים** | **כן** אם סטודנט שבשדה קבוצות השיוך שלו מופיעה המילה "מילואים" לא ייחסם בגלל הקורס הזה. |
| **החרגת כיתה נפרדת** | **כן** אם סטודנט שבשדה הכיתה שלו מופיעה המילה "נפרד" לא ייחסם בגלל הקורס הזה. |

לחצו **שמירת שינויים**.

כדי שהחסימה תפעל בפועל צריכים להתקיים יחד: הקורס מסומן כחובה, נקבע מועד, החסימה מופעלת, המועד כבר עבר, והלומד רשום לקורס ועדיין לא השלים אותו.

### מה הלומד רואה

לפני המועד אין שינוי בגישה.

אחרי המועד, אם הקורס לא הושלם:

- בתחתית ה־Dashboard, צמודה לפוטר, מופיעה הודעה אדומה: "לא ביצעת את לומדות החובה ולכן תכני המודל חסומים בעבורך."
- אריחי הקורסים נשארים גלויים.
- אפשר להיכנס לקורס החובה הזה ולכל קורס חובה נוסף שהלומד רשום אליו.
- ניסיון להיכנס לקורס רגיל, גם בקישור ישיר, מחזיר ל־Dashboard.

אם ללומד כמה קורסי חובה, החסימה נשארת כל עוד לפחות אחד מהם עבר את המועד ולא הושלם.

### מתי החסימה יורדת

החסימה יורדת מעצמה, בלי פעולה מצד הלומד, כאשר אחד מאלה קורה:

- הלומד השלים את הקורס לפי תנאי ההשלמה.
- גורם מורשה סימן ידנית שהקורס הושלם.
- הלומד הוסר מהקורס.
- סימנתם **קורס חובה** כ־**לא**, או כיביתם את **הפעלת חסימה לאחר המועד**.

### מעקב

בתחתית מסך ההגדרה מופיע **מצב נוכחי**:

- האם החסימה פעילה עכשיו.
- המועד שנקבע.
- כמה משתמשים רשומים.
- כמה השלימו.
- כמה משתמשים הקורס חוסם כרגע.

**הצגת דוח משתמשים** מציגה לכל רשום אם השלים, אם הוא מוחרג, ואם הקורס חוסם אותו כעת.

### מי לא נחסם

מרצים, מנהלים ובעלי תפקיד הוראה או ניהול לא נחסמים. סטודנטים בקבוצות המילואים או בכיתה נפרדת לא נחסמים רק אם ההחרגה המתאימה מסומנת **כן** בקורס.
