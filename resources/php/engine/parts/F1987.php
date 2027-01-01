<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1987 {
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
if ((($l2 === 0))) { goto B17; }
if ((($l1 === 0))) { goto B15; }
F670::run(($l3 + 56) & 0xFFFFFFFF, $l0);
namespace\__storeI64($l3 + 144, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l3 + 136, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l3 + 128, (namespace\__loadI64($l3 + 56)));
namespace\f704(($l3 + 80) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 144)) < 1))) { goto B30; }
namespace\f64(($l3 + 128) & 0xFFFFFFFF);
B30:
$l4 = (namespace\__loadI64($l3 + 96));
$l5 = (namespace\__loadI32($l3 + 80));
$l6 = (namespace\__loadI64($l3 + 88));
if (((($l6 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B40; }
if (((((namespace\f341($l0, 1228032)) & 1) === 0))) { goto B40; }
namespace\f344($l5, $l6, $l4);
goto B14;
B40:
$l7 = namespace\__add64(((((1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 1), -1);
$l8 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B53; }
$l9 = ($l8 + 24) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l8 + 16) & 0xFFFFFFFF)));
$t15 = namespace\__loadI64((($l8 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l10 < -6917529027641081856));
if ((((($l11) ? (((($l10 >> 56) & 255)) & 31) : $t15) !== 2))) { goto B60; }
$t17 = namespace\__loadI32($l8);
if ((((namespace\__loadI3216U((($l11) ? $l8 : $t17))) === 28265))) { goto B59; }
B60:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l8 = $l9;
continue 1;
B59:
break;
}
$l7 = (namespace\__loadI64($l9 + 16));
$t21 = namespace\__loadI64($l9 + 8);
$l8 = (int)(($l7 < -6917529027641081856));
$l10 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $t21;
if ((($l10 === 11))) { goto B79; }
$l8 = 0;
if ((($l10 !== 5))) { goto B78; }
$t24 = namespace\__loadI32($l9);
$l9 = (($l7 < -6917529027641081856)) ? $l9 : $t24;
if (((namespace\f21($l9, 1060026, 5)))) { goto B90; }
namespace\f344($l5, $l6, $l4);
goto B16;
B90:
if (((namespace\f21($l9, 1056705, 5)))) { goto B78; }
namespace\f344($l5, $l6, $l4);
$l8 = 3;
goto B13;
B79:
$t29 = namespace\__loadI32($l9);
$l8 = (int)(((namespace\f21(($l8) ? $l9 : $t29, 1053998, 11)) === 0));
B78:
namespace\f344($l5, $l6, $l4);
goto B13;
B53:
namespace\f344($l5, $l6, $l4);
B17:
$l7 = (\is_int($v64 = $l1 - $l2) ? $v64 : namespace\__sub64($l1, $l2));
$l10 = namespace\__add64((((($l1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? 0 : $l7), 1);
$l8 = ($l0 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((($l10 === 0))) { goto B14; }
namespace\f65(($l3 + 32) & 0xFFFFFFFF, $l8);
$l2 = (namespace\__loadI64($l3 + 48));
namespace\__storeI64($l3 + 120, $l2);
namespace\__storeI64($l3 + 112, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 104, (namespace\__loadI64($l3 + 32)));
F670::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l3 + 24));
$l1 = (namespace\__loadI64($l3 + 16));
$l9 = (namespace\__loadI32($l3 + 12));
$l11 = (namespace\__loadI32($l3 + 8));
if ((($l2 < 1))) { goto B140; }
namespace\f64(($l3 + 104) & 0xFFFFFFFF);
B140:
namespace\__storeI64($l3 + 168, $l7);
namespace\__storeI64($l3 + 160, $l1);
namespace\__storeI32($l3 + 156, $l9);
namespace\__storeI32($l3 + 152, $l11);
if (((((namespace\f66(($l3 + 152) & 0xFFFFFFFF, 1227864)) & 1) === 0))) { goto B149; }
$l8 = 2;
if ((($l7 < 1))) { goto B13; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
goto B13;
B149:
if (((((namespace\f66(($l3 + 152) & 0xFFFFFFFF, 1227936)) & 1) === 0))) { goto B159; }
$l8 = 2;
if ((($l7 < 1))) { goto B13; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
goto B13;
B159:
if (((((namespace\f66(($l3 + 152) & 0xFFFFFFFF, 1227816)) & 1) === 0))) { goto B169; }
$l8 = 2;
if ((($l7 < 1))) { goto B13; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
goto B13;
B169:
if (((((namespace\f66(($l3 + 152) & 0xFFFFFFFF, 1227912)) & 1) === 0))) { goto B179; }
$l8 = 2;
if ((($l7 < 1))) { goto B13; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
goto B13;
B179:
$l9 = (namespace\f66(($l3 + 152) & 0xFFFFFFFF, 1227960));
if ((($l7 < 1))) { goto B191; }
namespace\f64(($l3 + 152) & 0xFFFFFFFF);
B191:
$l8 = ($l8 + 24) & 0xFFFFFFFF;
if (((($l9 & 1) === 0))) { continue 1; }
break;
}
B16:
$l8 = 2;
goto B13;
B15:
namespace\f48(1224820938, 8);
namespace\__trap();
B14:
$l8 = 0;
B13:
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
return $l8;
}
}
