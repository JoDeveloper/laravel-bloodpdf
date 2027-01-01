<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F256 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = (namespace\__loadI64((($l1 + 32) & 0xFFFFFFFF)));
$l7 = (int)(($l6 === 0));
if (($l7)) { goto B13; }
F257::run(($l2 + 8) & 0xFFFFFFFF, 64, $l6, 3421661907);
$l4 = (namespace\__loadI32($l2 + 8));
$l5 = (namespace\__loadI64($l2 + 16));
B13:
namespace\__store24($l2 + 88, $l5, 0, $l4);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B29; }
$l8 = 0.5;
$l9 = 0.5;
$l4 = ((namespace\__loadI32($l1 + 24)) + $l3) & 0xFFFFFFFF;
$l10 = (F79::run($l4, 48));
if (((($l10 & 65535) === 0))) { goto B36; }
$l9 = 0.5;
$l11 = (namespace\__loadI3216U((($l4 + 768) & 0xFFFFFFFF))) & 65535;
if ((($l11 === 0))) { goto B36; }
$t10 = F258::run($l4, $l10);
$l9 = namespace\__fdiv(((float)($t10 & 65535)), ((float)$l11));
B36:
$l10 = (namespace\__loadI3216S((($l4 + 22) & 0xFFFFFFFF)));
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < namespace\__s32(1)))) { goto B51; }
$l8 = namespace\__fdiv(((float)($l10 & 65535)), (1000.0));
B51:
$l10 = (namespace\__loadI3216S((($l4 + 20) & 0xFFFFFFFF)));
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) >= namespace\__s32(1)))) { goto B59; }
$l12 = 0.7;
goto B58;
B59:
$l12 = namespace\__fdiv(((float)($l10 & 65535)), (1000.0));
B58:
$l5 = (namespace\__loadI64((($l4 + 1128) & 0xFFFFFFFF)));
namespace\__storeI64($l2 + 40, $l5);
namespace\__storeI64($l2 + 32, (namespace\__loadI64((($l4 + 1120) & 0xFFFFFFFF))));
namespace\__storeI64($l2 + 24, (namespace\__loadI64((($l4 + 1112) & 0xFFFFFFFF))));
$l12 = (($l12 > (0.0))) ? $l12 : (0.7);
$l8 = (($l8 > (0.0))) ? $l8 : (0.5);
$l9 = (($l9 > (0.0))) ? $l9 : (0.5);
if ((($l5 > 0))) { goto B80; }
if ((($l5 !== -5764607523034234880))) { goto B79; }
B80:
namespace\f73(($l2 + 24) & 0xFFFFFFFF);
B79:
namespace\__storeF64($l2 + 72, $l12);
namespace\__storeF64($l2 + 64, $l8);
namespace\__storeF64($l2 + 56, $l9);
namespace\__storeI328($l2 + 84, (namespace\__loadI328U((($l4 + 1612) & 0xFFFFFFFF))));
namespace\__storeI32($l2 + 80, (namespace\__loadI32((($l4 + 1604) & 0xFFFFFFFF))));
namespace\__storeI3216($l2 + 85, (namespace\__loadI3216U((($l4 + 1613) & 0xFFFFFFFF))));
namespace\__storeF64($l2 + 48, (namespace\__loadF64((($l4 + 1592) & 0xFFFFFFFF))));
$t24 = F68::run(($l2 + 88) & 0xFFFFFFFF, 64, 3421661907);
namespace\__copy($__bloodpdfEngineM, $t24, ($l2 + 24) & 0xFFFFFFFF, 64);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l3 = ($l3 + 1624) & 0xFFFFFFFF;
continue 1;
}
B29:
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 96)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 104)));
$t28 = namespace\__loadI328U($l1 + 104);
namespace\__storeI328($l0 + 24, ($l7) ? 0 : $t28);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
