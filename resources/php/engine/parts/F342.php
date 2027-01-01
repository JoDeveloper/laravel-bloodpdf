<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F342 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 152);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l2))) { goto B17; }
$l5 = ($l1 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
namespace\f65(($l3 + 32) & 0xFFFFFFFF, $l5);
$l6 = (namespace\__loadI64($l3 + 48));
namespace\__storeI64($l3 + 120, $l6);
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 104, (namespace\__loadI64($l3 + 32)));
F887::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 24));
$l8 = (namespace\__loadI64($l3 + 16));
$l9 = (namespace\__loadI32($l3 + 12));
$l10 = (namespace\__loadI32($l3 + 8));
if ((($l6 < 1))) { goto B40; }
namespace\f64(($l3 + 104) & 0xFFFFFFFF);
B40:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI32($l3 + 132, $l9);
namespace\__storeI32($l3 + 128, $l10);
namespace\__storeI64($l3 + 144, $l7);
namespace\__storeI64($l3 + 136, $l8);
$l9 = 0;
$l11 = (int)(($l7 < -6917529027641081856));
$l8 = namespace\__add64((($l11) ? (((($l7 >> 56) & 255)) & 31) : $l8), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B52; }
$t10 = ($l8 & 0xFFFFFFFF);
if ($t10 === 0) { goto B57; } elseif ($t10 === 1) { goto B58; } else { goto B57; }
B58:
if (((namespace\f21(($l11) ? (($l3 + 128) & 0xFFFFFFFF) : $l10, 1050886, 5)))) { goto B52; }
if ((($l7 < 1))) { goto B51; }
namespace\f64(($l3 + 128) & 0xFFFFFFFF);
goto B51;
B57:
$l9 = (int)(((namespace\__loadI32((($l11) ? (($l3 + 128) & 0xFFFFFFFF) : $l10))) === 1819112552));
B52:
if ((($l7 < 1))) { goto B73; }
namespace\f64(($l3 + 128) & 0xFFFFFFFF);
B73:
if ((($l9 === 0))) { continue 1; }
B51:
$l7 = (namespace\__loadI64($l5 + 32));
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { continue 2; }
$l10 = ((namespace\__loadI32($l5 + 24)) + $l9) & 0xFFFFFFFF;
if (((((namespace\f66($l10, 1241352)) & 1) === 0))) { goto B88; }
$l8 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l3 + 96, $l8);
namespace\__storeI64($l3 + 88, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l10)));
if ((($l8 > 0))) { goto B102; }
if ((($l8 !== -5764607523034234880))) { goto B101; }
B102:
namespace\f73(($l3 + 80) & 0xFFFFFFFF);
B101:
$l8 = (namespace\__loadI64((($l10 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l3 + 72, $l8);
namespace\__storeI64($l3 + 64, (namespace\__loadI64((($l10 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l3 + 56, (namespace\__loadI64((($l10 + 24) & 0xFFFFFFFF))));
if ((($l8 > 0))) { goto B118; }
if ((($l8 !== -5764607523034234880))) { goto B117; }
B118:
namespace\f73(($l3 + 56) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l3 + 72));
B117:
$t33 = namespace\__loadI32($l3 + 80);
$t34 = namespace\__loadI32($l3 + 84);
$t35 = namespace\__loadI64($l3 + 88);
$t36 = namespace\__loadI64($l3 + 96);
$t37 = namespace\__loadI32($l3 + 56);
$t38 = namespace\__loadI32($l3 + 60);
$t39 = namespace\__loadI64($l3 + 64);
F1658::run(($l3 + 152) & 0xFFFFFFFF, $t33, $t34, $t35, $t36, $t37, $t38, $t39, $l8);
B88:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
break;
}
B17:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 168)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 160)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 152)));
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
