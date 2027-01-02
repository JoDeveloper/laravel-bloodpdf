<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F422 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 56);
$l4 = (namespace\__loadI64($l1 + 32));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l4))) { goto B23; }
$l6 = ($l5 & 0xFFFFFFFF);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l6 = ((namespace\__loadI32($l1 + 24)) + ((($l6 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = ($l6 + 664) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64((($l6 + 680) & 0xFFFFFFFF)));
$t4 = namespace\__loadI64((($l6 + 672) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t4;
if ((($l10 === 0))) { continue 1; }
$l11 = ($l10 & 0xFFFFFFFF);
$l6 = (namespace\__loadI32($l3 + 56));
$l8 = (namespace\__loadI64($l3 + 64));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B45; }
$l12 = (namespace\__loadI64((($l6 + 16) & 0xFFFFFFFF)));
$t10 = namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
if ((((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t10) !== $l10))) { goto B50; }
$t12 = namespace\__loadI32($l6);
$t13 = namespace\__loadI32($l7);
if ((((namespace\f21(($l13) ? $l6 : $t12, ($l9) ? $l7 : $t13, $l11)) === 0))) { continue 2; }
B50:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l6 = ($l6 + 40) & 0xFFFFFFFF;
continue 1;
}
B45:
F316::run($l3, $l1, $l2, 1, $l7);
$l8 = (namespace\__loadI64($l7 + 16));
namespace\__storeI64($l3 + 32, $l8);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l7)));
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l7 + 8)));
$l14 = (namespace\__loadF64($l3 + 8));
$l15 = (namespace\__loadF64($l3));
if ((($l8 > 0))) { goto B81; }
if ((($l8 !== -5764607523034234880))) { goto B80; }
B81:
namespace\f115(($l3 + 16) & 0xFFFFFFFF);
B80:
namespace\__storeF64($l3 + 48, $l14);
namespace\__storeF64($l3 + 40, $l15);
$t23 = namespace\f69(($l3 + 56) & 0xFFFFFFFF, 40, 1589823039);
namespace\__copy($__bloodpdfEngineM, $t23, ($l3 + 16) & 0xFFFFFFFF, 40);
continue 1;
}
B23:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 56)));
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
