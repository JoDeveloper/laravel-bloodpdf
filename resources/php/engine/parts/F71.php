<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F71 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
$t2 = namespace\__loadI32($l1);
$l8 = ($l5) ? $l1 : $t2;
$l9 = 0;
$l10 = (namespace\__loadI64($l0 + 8));
$l4 = $l10;
$l11 = (namespace\__loadI32($l0));
$l5 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B23; }
$l12 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
if ((((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t7) !== $l6))) { goto B29; }
if ((($l6 === 0))) { goto B28; }
$t10 = namespace\__loadI32($l5);
if ((((namespace\f21(($l13) ? $l5 : $t10, $l8, $l7)) === 0))) { goto B28; }
B29:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
B28:
break;
}
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B50; }
namespace\__store24($l3 + 40, 0, $l10, $l11);
F72::run(($l3 + 40) & 0xFFFFFFFF, $l10, $l10);
$l11 = (namespace\__loadI32($l3 + 40));
$l4 = (namespace\__loadI64($l3 + 48));
namespace\__store24($l0, (namespace\__loadI64($l3 + 56)), $l4, $l11);
B50:
namespace\__storeI32((((($l11 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l2);
goto B22;
B23:
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 24, $l4);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l1)));
if ((($l4 > 0))) { goto B80; }
if ((($l4 !== -5764607523034234880))) { goto B79; }
B80:
namespace\f73(($l3 + 8) & 0xFFFFFFFF);
B79:
namespace\__storeI32($l3 + 32, $l2);
$l5 = (F68::run($l0, 32, 3975276861));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l5, (namespace\__loadI64($l3 + 8)));
B22:
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
