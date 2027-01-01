<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F711 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 104);
$l3 = (namespace\__loadI64($l0 + 32));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l3))) { goto B24; }
$l5 = ($l4 & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l4 = $l6;
$l7 = ((namespace\__loadI32($l0 + 24)) + ((($l5 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l7 + 1616)) !== 1))) { continue 1; }
$l4 = $l6;
if ((((namespace\__loadI328U($l7 + 786)) !== 1))) { continue 1; }
$l8 = ($l7 + 1112) & 0xFFFFFFFF;
$l5 = (namespace\__loadI32($l2 + 104));
$l4 = (namespace\__loadI64($l2 + 112));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B44; }
$l9 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$t11 = namespace\__loadI64((($l5 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$l11 = ($l10) ? (((($l9 >> 56) & 255)) & 31) : $t11;
$l9 = (namespace\__loadI64($l7 + 1128));
$t13 = namespace\__loadI64($l7 + 1120);
$l12 = (int)(($l9 < -6917529027641081856));
if ((($l11 !== (($l12) ? (((($l9 >> 56) & 255)) & 31) : $t13)))) { goto B49; }
$t15 = namespace\__loadI32($l7 + 1112);
$l12 = ($l12) ? $l8 : $t15;
$t16 = namespace\__loadI32($l5);
$l10 = ($l10) ? $l5 : $t16;
if ((($l11 === 0))) { goto B23; }
if ((((namespace\f21($l10, $l12, ($l11 & 0xFFFFFFFF))) === 0))) { goto B23; }
B49:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
B44:
$l4 = (namespace\__loadI64($l8 + 16));
namespace\__storeI64($l2 + 24, $l4);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l8)));
if ((($l4 > 0))) { goto B84; }
if ((($l4 !== -5764607523034234880))) { goto B83; }
B84:
namespace\f73(($l2 + 8) & 0xFFFFFFFF);
B83:
$l5 = (namespace\f74(($l2 + 104) & 0xFFFFFFFF, 24, 597048883));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l5, (namespace\__loadI64($l2 + 8)));
$l4 = (namespace\__loadI64((($l7 + 1152) & 0xFFFFFFFF)));
$t30 = namespace\__loadI64((($l7 + 1144) & 0xFFFFFFFF));
$l5 = (int)(($l4 < -6917529027641081856));
$l9 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t30;
if ((($l9 === 0))) { goto B102; }
namespace\__storeI64($l2 + 40, $l9);
namespace\__storeI32($l2 + 36, 0);
$l10 = (int)(($l4 === 0));
namespace\__storeI64($l2 + 48, ($l10) ? 0 : -5764607523034234880);
$t32 = namespace\__loadI32($l7 + 1136);
namespace\__storeI32($l2 + 32, ($l5) ? (($l7 + 1136) & 0xFFFFFFFF) : $t32);
if ((($l10 === 0))) { goto B101; }
goto B100;
B102:
namespace\__storeI32($l2 + 36, 0);
$l4 = (namespace\__loadI64($l7 + 104));
$l5 = (int)(($l4 === 0));
namespace\__storeI64($l2 + 48, ($l5) ? 0 : -5764607523034234880);
$t35 = namespace\__loadI32($l7 + 88);
$l10 = (int)(($l4 < -6917529027641081856));
namespace\__storeI32($l2 + 32, ($l10) ? (($l7 + 88) & 0xFFFFFFFF) : $t35);
$t36 = namespace\__loadI64($l7 + 96);
namespace\__storeI64($l2 + 40, ($l10) ? (((($l4 >> 56) & 255)) & 31) : $t36);
if (($l5)) { goto B100; }
B101:
namespace\f73(($l2 + 32) & 0xFFFFFFFF);
B100:
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l2 + 48)));
namespace\__storeI64($l2 + 88, (namespace\__loadI64($l2 + 40)));
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l2 + 32)));
namespace\__store24($l2 + 56, 0, 15, 1089979);
namespace\f191(($l2 + 80) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l2 + 96)) < 1))) { goto B146; }
namespace\f64(($l2 + 80) & 0xFFFFFFFF);
B146:
namespace\f186(($l2 + 56) & 0xFFFFFFFF, 1088783, 100, 597048883);
$l5 = (namespace\f74($l1, 24, 597048883));
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l5, (namespace\__loadI64($l2 + 56)));
goto B23;
B24:
$t47 = namespace\__loadI32($l2 + 104);
$t48 = namespace\__loadI64($l2 + 112);
$t49 = namespace\__loadI64($l2 + 120);
namespace\f344($t47, $t48, $t49);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return;
B23:
$l4 = $l6;
continue 1;
}
}
}
