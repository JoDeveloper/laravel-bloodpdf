<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F288 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
$l5 = (namespace\__loadI64($l1 + 136));
if ((($l5 === 0))) { goto B19; }
F251::run(($l2 + 8) & 0xFFFFFFFF, 96, $l5, 3568184845);
$l3 = (namespace\__loadI32($l2 + 8));
$l4 = (namespace\__loadI64($l2 + 16));
B19:
$l6 = ((($l2 + 24) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
namespace\__store24($l2 + 120, $l4, 0, $l3);
$l7 = ((($l2 + 24) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B37; }
$l3 = ((namespace\__loadI32($l1 + 128)) + $l8) & 0xFFFFFFFF;
namespace\__storeI64($l6 + 16, (namespace\__loadI64((($l3 + 80) & 0xFFFFFFFF))));
namespace\__storeI64($l6, (namespace\__loadI64((($l3 + 64) & 0xFFFFFFFF))));
namespace\__storeI64($l6 + 8, (namespace\__loadI64((($l3 + 72) & 0xFFFFFFFF))));
namespace\__storeI64($l2 + 24, 0);
namespace\__storeI64($l2 + 32, 0);
namespace\__storeI64($l2 + 40, 0);
namespace\__storeI64($l2 + 48, 0);
$l4 = (namespace\__loadI64($l2 + 72));
if ((($l4 > 0))) { goto B55; }
if ((($l4 !== -5764607523034234880))) { goto B54; }
B55:
namespace\f115($l6);
B54:
namespace\__fill($__bloodpdfEngineM, $l7, 0, 36);
$l9 = (namespace\__loadI32((($l3 + 88) & 0xFFFFFFFF)));
if ((($l9 === 0))) { goto B66; }
namespace\__storeI32($l2 + 112, $l9);
$l10 = (namespace\__loadF64((($l3 + 56) & 0xFFFFFFFF)));
$l11 = (namespace\__loadF64((($l3 + 48) & 0xFFFFFFFF)));
$l12 = (namespace\__loadF64((($l3 + 40) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64((($l3 + 32) & 0xFFFFFFFF)));
$l14 = (namespace\__loadF64((($l3 + 24) & 0xFFFFFFFF)));
$l15 = (namespace\__loadF64((($l3 + 16) & 0xFFFFFFFF)));
$l16 = (namespace\__loadF64((($l3 + 8) & 0xFFFFFFFF)));
$l17 = (F289::run((namespace\__loadF64($l3))));
$l16 = (F289::run($l16));
$l15 = (F289::run($l15));
namespace\__storeF64($l2 + 48, (F289::run($l14)));
namespace\__storeF64($l2 + 40, $l15);
namespace\__storeF64($l2 + 32, $l16);
namespace\__storeF64($l2 + 24, $l17);
namespace\__storeF64($l2 + 80, (F289::run($l13)));
namespace\__storeF64($l2 + 88, (F289::run($l12)));
namespace\__storeF64($l2 + 96, (F289::run($l11)));
namespace\__storeF64($l2 + 104, (F289::run($l10)));
B66:
$t30 = F247::run(($l2 + 120) & 0xFFFFFFFF, 96, 3568184845);
namespace\__copy($__bloodpdfEngineM, $t30, ($l2 + 24) & 0xFFFFFFFF, 96);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 1;
}
B37:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 128)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 120)));
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
}
}
