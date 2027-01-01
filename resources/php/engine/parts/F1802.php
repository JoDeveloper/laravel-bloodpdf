<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1802 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l4 = (namespace\__loadI328U($l1 + 12));
if ((($l4 === 1))) { goto B8; }
$l5 = (namespace\__loadI328U($l2 + 12));
if ((($l5 !== 1))) { goto B7; }
B8:
namespace\__storeI64($l0, 0);
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 7, 0);
return;
B7:
$l6 = 0.0;
$l7 = (namespace\__loadF64($l1));
if ((($l7 <= (0.0)))) { goto B33; }
$l6 = 0.0;
$l8 = (namespace\__loadF64($l2));
if ((($l8 <= (0.0)))) { goto B32; }
if (($l4)) { goto B28; }
if ((($l5 === 0))) { goto B31; }
goto B29;
B33:
$l1 = 0;
$l8 = (namespace\__loadF64($l2));
if (((((int)(($l8 <= (0.0)))) === 0))) { goto B30; }
goto B25;
B32:
if (($l4)) { goto B27; }
B31:
$l1 = 0;
goto B25;
B30:
$l3 = 0;
$l9 = 0;
$l10 = 0;
if ((($l5 === 0))) { goto B24; }
B29:
$l4 = (namespace\__loadI328U($l2 + 15));
$l1 = (namespace\__loadI328U($l2 + 14));
$l3 = (namespace\__loadI328U($l2 + 13));
$l10 = (namespace\__loadI32($l2 + 8));
$l9 = $l5;
$l6 = $l8;
goto B24;
B28:
if (($l5)) { goto B26; }
B27:
namespace\__storeI328($l0 + 16, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
return;
B26:
if (((((F1806::run($l1, $l2)) & 1) === 0))) { goto B90; }
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
namespace\__storeI328($l0 + 16, ($l3 ^ 4294967295) & 1);
return;
B90:
$l4 = (F1809::run($l7, $l4));
$l5 = (F1809::run($l8, $l5));
if (((($l3 & 1) === 0))) { goto B105; }
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) <= ($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5)))) { goto B108; }
namespace\__storeI328($l0 + 16, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
return;
B108:
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
return;
B105:
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < ($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5)))) { goto B125; }
namespace\__storeI328($l0 + 16, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l1)));
return;
B125:
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l2)));
return;
B25:
$l3 = 0;
$l9 = 0;
$l10 = 0;
B24:
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI328($l0 + 15, $l4);
namespace\__storeI328($l0 + 14, $l1);
namespace\__storeI328($l0 + 13, $l3);
namespace\__storeI328($l0 + 12, $l9);
namespace\__storeI32($l0 + 8, $l10);
namespace\__storeF64($l0, $l6);
}
}
