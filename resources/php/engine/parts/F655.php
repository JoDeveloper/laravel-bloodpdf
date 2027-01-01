<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F655 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI32(0 + 1298696));
$l5 = (namespace\__loadI64(0 + 1297104));
F57::run(($l3 + 40) & 0xFFFFFFFF, (int)(($l4 === 0)), $l5);
$l6 = (namespace\__loadI64(0 + 1298464));
namespace\__storeI64($l3 + 32, $l6);
if ((($l6 === 0))) { goto B19; }
namespace\__storeI64(0 + 1298464, 0);
B19:
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B25; }
$l6 = $l2;
if ((!namespace\__ltu64(((\is_int($v64 = $l1 + $l6) ? $v64 : namespace\__add64($l1, $l6))), 4294967296))) { goto B25; }
if (($l1)) { goto B31; }
if (($l2)) { goto B24; }
B31:
namespace\__fill($__bloodpdfEngineM, ($l3 + 448) & 0xFFFFFFFF, 0, 56);
F174::run(($l3 + 504) & 0xFFFFFFFF, $l0);
$l2 = 4294967295;
if ((((namespace\__loadI328U($l3 + 504)) === 0))) { goto B40; }
$l2 = ($l3 + 512) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l3 + 808)) === 0))) { goto B45; }
namespace\f85((namespace\__loadI32($l3 + 792)));
B45:
$l7 = ($l3 + 416) & 0xFFFFFFFF;
F639::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l6);
$l6 = (namespace\__loadI64($l3 + 24));
$l8 = (namespace\__loadI64($l3 + 16));
$l9 = (namespace\__loadI32($l3 + 12));
$l10 = (namespace\__loadI32($l3 + 8));
namespace\__copy($__bloodpdfEngineM, ($l3 + 136) & 0xFFFFFFFF, $l2, 280);
F656::run(($l3 + 920) & 0xFFFFFFFF);
$l1 = 0;
namespace\__fill($__bloodpdfEngineM, ($l3 + 824) & 0xFFFFFFFF, 0, 80);
namespace\__storeI64($l3 + 912, 4194304);
namespace\__storeI64($l3 + 904, 32);
F657::run(($l3 + 448) & 0xFFFFFFFF, $l10, $l9, $l8, $l6, ($l3 + 136) & 0xFFFFFFFF, ($l3 + 920) & 0xFFFFFFFF, ($l3 + 824) & 0xFFFFFFFF);
F336::run(($l3 + 824) & 0xFFFFFFFF);
F658::run(($l3 + 920) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l3 + 488));
$l11 = (namespace\__loadI64($l3 + 480));
$l6 = $l11;
$l9 = (namespace\__loadI32($l3 + 472));
$l2 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B79; }
if (((((namespace\f66($l2, 1217824)) & 1) === 0))) { goto B85; }
$l1 = $l1 | 1;
goto B84;
B85:
if (((((namespace\f66($l2, 1217464)) & 1) === 0))) { goto B92; }
$l1 = $l1 | 2;
goto B84;
B92:
if (((namespace\f66($l2, 1217560)) & 1)) { goto B100; }
if (((((namespace\f66($l2, 1217800)) & 1) === 0))) { goto B99; }
B100:
$l1 = $l1 | 4;
goto B84;
B99:
$l1 = ((namespace\f66($l2, 1217704)) & 1) ? ($l1 | 4) : $l1;
B84:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B79:
namespace\f344($l9, $l11, $l8);
$l2 = (namespace\__loadI32($l3 + 456));
F647::run(($l3 + 136) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l3 + 464)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l3 + 456)));
namespace\__storeI64($l7, (namespace\__loadI64($l3 + 448)));
namespace\__storeI32($l3 + 440, $l1);
F179::run($l0, ($l3 + 136) & 0xFFFFFFFF);
B40:
if ((((namespace\__loadI32(0 + 1298696)) === 0))) { goto B132; }
if (((namespace\__loadI32(0 + 1297096)))) { goto B137; }
namespace\__storeI64(0 + 1297104, $l5);
goto B136;
B137:
F55::run($l5);
B136:
if (($l4)) { goto B132; }
F56::run();
B132:
F58::run(($l3 + 40) & 0xFFFFFFFF);
$t39 = namespace\__loadI64(0 + 1298464);
$l6 = (namespace\__loadI64($l3 + 32));
if ((($t39 === $l6))) { goto B151; }
namespace\__storeI64(0 + 1298464, $l6);
B151:
$__bloodpdfEngineG0 = ($l3 + 1024) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
B25:
F51::run(700306636, 4294967295);
namespace\__trap();
B24:
F51::run(700306636, 4294967295);
namespace\__trap();
}
}
