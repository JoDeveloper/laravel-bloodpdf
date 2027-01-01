<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1823 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l1 + 48) & 0xFFFFFFFF;
namespace\f65(($l2 + 80) & 0xFFFFFFFF, $l3);
$l4 = (namespace\__loadI64($l2 + 96));
namespace\__storeI64($l2 + 216, $l4);
$l5 = (namespace\__loadI64($l2 + 88));
namespace\__storeI64($l2 + 208, $l5);
namespace\__storeI32($l2 + 204, (namespace\__loadI32($l2 + 84)));
$l6 = (namespace\__loadI32($l2 + 80));
namespace\__storeI32($l2 + 200, $l6);
namespace\f65(($l2 + 56) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 72));
namespace\__storeI64($l2 + 192, $l7);
namespace\__storeI64($l2 + 184, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 176, (namespace\__loadI64($l2 + 56)));
F1660::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 176) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l2 + 48));
namespace\__storeI64($l2 + 168, $l8);
namespace\__storeI64($l2 + 160, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 152, (namespace\__loadI64($l2 + 32)));
if ((($l7 < 1))) { goto B41; }
namespace\f64(($l2 + 176) & 0xFFFFFFFF);
B41:
namespace\f65(($l2 + 8) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 144, $l7);
$l9 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 136, $l9);
namespace\__storeI32($l2 + 132, (namespace\__loadI32($l2 + 12)));
$l10 = (namespace\__loadI32($l2 + 8));
namespace\__storeI32($l2 + 128, $l10);
if ((($l8 < 1))) { goto B58; }
namespace\f64(($l2 + 152) & 0xFFFFFFFF);
B58:
$l1 = 0;
$l11 = (int)(($l7 < -6917529027641081856));
if ((((($l11) ? (((($l7 >> 56) & 255)) & 31) : $l9) !== 8))) { goto B64; }
$l1 = (int)(((namespace\__loadI64((($l11) ? (($l2 + 128) & 0xFFFFFFFF) : $l10))) === 4496972215512034364));
B64:
if ((($l7 < 1))) { goto B71; }
namespace\f64(($l2 + 128) & 0xFFFFFFFF);
B71:
if ((($l1 === 0))) { goto B82; }
$l1 = 0;
$l7 = namespace\__add64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5), -1);
if ((((2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B78; }
$t21 = ($l7 & 0xFFFFFFFF);
if ($t21 === 0) { goto B81; } elseif ($t21 === 1) { goto B80; } elseif ($t21 === 2) { goto B79; } else { goto B81; }
B82:
if ((($l4 < 1))) { goto B77; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
goto B77;
B81:
if ((((namespace\__loadI328U(((($l4 < -6917529027641081856)) ? (($l2 + 200) & 0xFFFFFFFF) : $l6))) !== 48))) { goto B78; }
$l7 = 0;
$l8 = 3;
$l3 = 0;
$l1 = 1050207;
if ((($l4 < 1))) { goto B76; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
goto B76;
B80:
$l10 = (($l4 < -6917529027641081856)) ? (($l2 + 200) & 0xFFFFFFFF) : $l6;
if ((((namespace\__loadI3216U($l10)) !== 12331))) { goto B109; }
$l7 = 0;
$l8 = 3;
$l3 = 0;
$l1 = 1050207;
if ((($l4 < 1))) { goto B76; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
goto B76;
B109:
if ((((namespace\__loadI3216U($l10)) !== 12333))) { goto B78; }
$l7 = 0;
$l8 = 3;
$l3 = 0;
$l1 = 1050207;
if ((($l4 < 1))) { goto B76; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
goto B76;
B79:
$l1 = (int)(((namespace\f21((($l4 < -6917529027641081856)) ? (($l2 + 200) & 0xFFFFFFFF) : $l6, 1089082, 3)) === 0));
B78:
if ((($l4 < 1))) { goto B138; }
namespace\f64(($l2 + 200) & 0xFFFFFFFF);
B138:
if ((($l1 === 0))) { goto B77; }
$l7 = 0;
$l8 = 3;
$l3 = 0;
$l1 = 1050207;
goto B76;
B77:
$l7 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l2 + 120, $l7);
namespace\__storeI64($l2 + 112, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l2 + 104, (namespace\__loadI64($l3)));
if ((($l7 > 0))) { goto B159; }
if ((($l7 !== -5764607523034234880))) { goto B158; }
B159:
namespace\f73(($l2 + 104) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 120));
B158:
$l8 = (namespace\__loadI64($l2 + 112));
$l3 = (namespace\__loadI32($l2 + 108));
$l1 = (namespace\__loadI32($l2 + 104));
B76:
namespace\__storeI32($l0, $l1);
namespace\__storeI32($l0 + 4, $l3);
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l2 + 224) & 0xFFFFFFFF;
}
}
