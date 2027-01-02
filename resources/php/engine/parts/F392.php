<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F392 {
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
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 104);
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l1))) { goto B21; }
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l4 = $l6;
$l7 = ($l0 + ((($l5 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 1616)) !== 1))) { continue 1; }
$l4 = $l6;
if ((((namespace\__loadI328U($l7 + 786)) !== 1))) { continue 1; }
$l8 = ($l7 + 1112) & 0xFFFFFFFF;
$l5 = (namespace\__loadI32($l3 + 104));
$l4 = (namespace\__loadI64($l3 + 112));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B40; }
$l9 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t9 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t9;
$l9 = (namespace\__loadI64($l7 + 1128));
$t11 = namespace\__loadI64($l7 + 1120);
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l11 !== (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t11)))) { goto B45; }
$t13 = namespace\__loadI32($l7 + 1112);
$l12 = ($l12) ? $l8 : $t13;
$t14 = namespace\__loadI32($l5);
$l10 = ($l10) ? $l5 : $t14;
if ((($l11 === 0))) { goto B20; }
if ((((namespace\f21($l10, $l12, ($l11 & 0xFFFFFFFF))) === 0))) { goto B20; }
B45:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
B40:
$l4 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l3 + 24, $l4);
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l8)));
if ((($l4 > 0))) { goto B80; }
if ((($l4 !== -5764607523034234880))) { goto B79; }
B80:
namespace\f115(($l3 + 8) & 0xFFFFFFFF);
B79:
$l5 = (namespace\f69(($l3 + 104) & 0xFFFFFFFF, 24, 597048883));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l3 + 16)));
namespace\__storeI64($l5, (namespace\__loadI64($l3 + 8)));
$l4 = (namespace\__loadI64((($l7 + 1152) & 0xFFFFFFFF)));
$t28 = namespace\__loadI64((($l7 + 1144) & 0xFFFFFFFF));
$l5 = (int)(($l4 < -6917529027641081856));
$l9 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t28;
if ((($l9 === 0))) { goto B98; }
namespace\__storeI64($l3 + 40, $l9);
namespace\__storeI32($l3 + 36, 0);
$l10 = (int)(($l4 === 0));
namespace\__storeI64($l3 + 48, ($l10) ? 0 : -5764607523034234880);
$t30 = namespace\__loadI32($l7 + 1136);
namespace\__storeI32($l3 + 32, ($l5) ? (($l7 + 1136) & 0xFFFFFFFF) : $t30);
if ((($l10 === 0))) { goto B97; }
goto B96;
B98:
namespace\__storeI32($l3 + 36, 0);
$l4 = (namespace\__loadI64($l7 + 104));
$l5 = (int)(($l4 === 0));
namespace\__storeI64($l3 + 48, ($l5) ? 0 : -5764607523034234880);
$t33 = namespace\__loadI32($l7 + 88);
$l10 = (int)(($l4 < -6917529027641081856));
namespace\__storeI32($l3 + 32, ($l10) ? (($l7 + 88) & 0xFFFFFFFF) : $t33);
$t34 = namespace\__loadI64($l7 + 96);
namespace\__storeI64($l3 + 40, ($l10) ? (((($l4 >> 56) & 255)) & 31) : $t34);
if (($l5)) { goto B96; }
B97:
namespace\f115(($l3 + 32) & 0xFFFFFFFF);
B96:
namespace\__storeI64($l3 + 96, (namespace\__loadI64($l3 + 48)));
namespace\__storeI64($l3 + 88, (namespace\__loadI64($l3 + 40)));
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l3 + 32)));
namespace\__store24($l3 + 56, 0, 15, 1090920);
namespace\f184(($l3 + 80) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l3 + 96)) < 1))) { goto B142; }
namespace\f64(($l3 + 80) & 0xFFFFFFFF);
B142:
namespace\f179(($l3 + 56) & 0xFFFFFFFF, 1089666, 100, 597048883);
$l5 = (namespace\f69($l2, 24, 597048883));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l3 + 72)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l5, (namespace\__loadI64($l3 + 56)));
goto B20;
B21:
$t45 = namespace\__loadI32($l3 + 104);
$t46 = namespace\__loadI64($l3 + 112);
$t47 = namespace\__loadI64($l3 + 120);
namespace\f315($t45, $t46, $t47);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return;
B20:
$l4 = $l6;
continue 1;
}
}
}
