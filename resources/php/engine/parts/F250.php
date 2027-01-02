<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F250 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = (namespace\__loadI64((($l1 + 32) & 0xFFFFFFFF)));
if ((($l6 === 0))) { goto B14; }
F251::run(($l2 + 8) & 0xFFFFFFFF, 64, $l6, 3421661907);
$l4 = (namespace\__loadI32($l2 + 8));
$l5 = (namespace\__loadI64($l2 + 16));
B14:
namespace\__store24($l2 + 88, $l5, 0, $l4);
$l5 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B30; }
$l7 = 0.5;
$l8 = 0.5;
$l4 = ((namespace\__loadI32($l1 + 24)) + $l3) & 0xFFFFFFFF;
$l9 = (F74::run($l4, 48));
if (((($l9 & 65535) === 0))) { goto B37; }
$l8 = 0.5;
$l10 = (namespace\__loadI3216U((($l4 + 768) & 0xFFFFFFFF))) & 65535;
if ((($l10 === 0))) { goto B37; }
$t10 = F252::run($l4, $l9);
$l8 = namespace\__fdiv(((float)($t10 & 65535)), ((float)$l10));
B37:
$l9 = (namespace\__loadI3216S((($l4 + 22) & 0xFFFFFFFF)));
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < namespace\__s32(1)))) { goto B52; }
$l7 = namespace\__fdiv(((float)($l9 & 65535)), (1000.0));
B52:
$l9 = (namespace\__loadI3216S((($l4 + 20) & 0xFFFFFFFF)));
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) >= namespace\__s32(1)))) { goto B60; }
$l11 = 0.7;
goto B59;
B60:
$l11 = namespace\__fdiv(((float)($l9 & 65535)), (1000.0));
B59:
$l12 = (namespace\__loadI64((($l4 + 1128) & 0xFFFFFFFF)));
namespace\__storeI64($l2 + 40, $l12);
namespace\__storeI64($l2 + 32, (namespace\__loadI64((($l4 + 1120) & 0xFFFFFFFF))));
namespace\__storeI64($l2 + 24, (namespace\__loadI64((($l4 + 1112) & 0xFFFFFFFF))));
$l11 = (($l11 > (0.0))) ? $l11 : (0.7);
$l7 = (($l7 > (0.0))) ? $l7 : (0.5);
$l8 = (($l8 > (0.0))) ? $l8 : (0.5);
if ((($l12 > 0))) { goto B81; }
if ((($l12 !== -5764607523034234880))) { goto B80; }
B81:
namespace\f115(($l2 + 24) & 0xFFFFFFFF);
B80:
namespace\__storeF64($l2 + 72, $l11);
namespace\__storeF64($l2 + 64, $l7);
namespace\__storeF64($l2 + 56, $l8);
namespace\__storeI328($l2 + 84, (namespace\__loadI328U((($l4 + 1612) & 0xFFFFFFFF))));
namespace\__storeI32($l2 + 80, (namespace\__loadI32((($l4 + 1604) & 0xFFFFFFFF))));
namespace\__storeI3216($l2 + 85, (namespace\__loadI3216U((($l4 + 1613) & 0xFFFFFFFF))));
namespace\__storeF64($l2 + 48, (namespace\__loadF64((($l4 + 1592) & 0xFFFFFFFF))));
$t24 = F247::run(($l2 + 88) & 0xFFFFFFFF, 64, 3421661907);
namespace\__copy($__bloodpdfEngineM, $t24, ($l2 + 24) & 0xFFFFFFFF, 64);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l3 = ($l3 + 1624) & 0xFFFFFFFF;
continue 1;
}
B30:
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 96)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 104)));
$t28 = namespace\__loadI328U($l1 + 104);
namespace\__storeI328($l0 + 24, ((int)(($l6 !== 0))) & $t28);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
