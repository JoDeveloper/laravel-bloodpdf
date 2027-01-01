<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2486 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = $l1;
if ($t0 === 0) { goto B11; } elseif ($t0 === 1) { goto B10; } else { goto B9; }
B11:
F1098::run(($l5 + 48) & 0xFFFFFFFF, $l2, $l4);
if ((((namespace\__loadI64($l5 + 48)) !== 1))) { goto B8; }
$l6 = (namespace\__loadI64($l5 + 56));
namespace\__storeI328($l0 + 13, 1);
namespace\__storeI64($l0, $l6);
goto B8;
B10:
namespace\f65(($l5 + 88) & 0xFFFFFFFF, $l2);
$l6 = (namespace\__loadI64($l5 + 104));
namespace\__storeI64($l5 + 152, $l6);
namespace\__storeI64($l5 + 144, (namespace\__loadI64($l5 + 96)));
namespace\__storeI64($l5 + 136, (namespace\__loadI64($l5 + 88)));
F670::run(($l5 + 64) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 80));
namespace\__storeI64($l5 + 128, $l7);
namespace\__storeI64($l5 + 120, (namespace\__loadI64($l5 + 72)));
namespace\__storeI64($l5 + 112, (namespace\__loadI64($l5 + 64)));
if ((($l6 < 1))) { goto B41; }
namespace\f64(($l5 + 136) & 0xFFFFFFFF);
B41:
$l2 = (F1097::run(($l5 + 112) & 0xFFFFFFFF)) & 255;
if ((($l2 === 10))) { goto B46; }
namespace\__storeI328($l0 + 12, $l2);
B46:
if ((($l7 < 1))) { goto B8; }
namespace\f64(($l5 + 112) & 0xFFFFFFFF);
goto B8;
B9:
namespace\f65(($l5 + 24) & 0xFFFFFFFF, $l2);
$l8 = (namespace\__loadI64($l5 + 40));
namespace\__storeI64($l5 + 176, $l8);
namespace\__storeI64($l5 + 168, (namespace\__loadI64($l5 + 32)));
namespace\__storeI64($l5 + 160, (namespace\__loadI64($l5 + 24)));
F670::run($l5, ($l5 + 160) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 16));
$l7 = (namespace\__loadI64($l5 + 8));
$l4 = (namespace\__loadI32($l5 + 4));
$l1 = (namespace\__loadI32($l5));
if ((($l8 < 1))) { goto B75; }
namespace\f64(($l5 + 160) & 0xFFFFFFFF);
B75:
namespace\__storeI32($l5 + 188, $l4);
namespace\__storeI32($l5 + 184, $l1);
namespace\__storeI64($l5 + 200, $l6);
namespace\__storeI64($l5 + 192, $l7);
$l4 = 0;
$l9 = (int)(($l6 < -6917529027641081856));
if ((((($l9) ? (((($l6 >> 56) & 255)) & 31) : $l7) !== 12))) { goto B85; }
$l4 = (int)(((namespace\f21(($l9) ? (($l5 + 184) & 0xFFFFFFFF) : $l1, 1053324, 12)) === 0));
B85:
if ((($l6 < 1))) { goto B92; }
namespace\f64(($l5 + 184) & 0xFFFFFFFF);
B92:
$l1 = 0;
if (($l4)) { goto B98; }
$l6 = (F1092::run($l2, $l3));
if (((($l6 & 255) !== 1))) { goto B8; }
$l3 = (((($l6 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l1 = 1;
B98:
namespace\__storeI328($l0 + 14, $l1);
namespace\__storeI32($l0 + 8, $l3);
B8:
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}
