<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2455 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if ((($l6 !== 0))) { goto B7; }
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 168, $l5);
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l1)));
if ((($l5 > 0))) { goto B22; }
if ((($l5 !== -5764607523034234880))) { goto B21; }
B22:
namespace\f115(($l4 + 152) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l4 + 168));
B21:
$l6 = (namespace\__loadI64($l4 + 160));
$l2 = (namespace\__loadI32($l4 + 156));
$l3 = (namespace\__loadI32($l4 + 152));
goto B6;
B7:
$l7 = (namespace\__loadI64($l3 + 16));
$t13 = namespace\__loadI64($l3 + 8);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t13;
if ((($l6 !== 1))) { goto B44; }
$t15 = namespace\__loadI32($l2);
$l2 = (namespace\__loadI328U(((($l5 < -6917529027641081856)) ? $l2 : $t15)));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B50; }
$t18 = ($l8 & 0xFFFFFFFF);
if ($t18 === 0) { goto B53; } elseif ($t18 === 1) { goto B54; } else { goto B53; }
B54:
$t19 = namespace\__loadI32($l3);
$t20 = namespace\__loadI328U(((($l7 < -6917529027641081856)) ? $l3 : $t19));
F2751::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2, $t20);
$l5 = (namespace\__loadI64($l4 + 48));
$l6 = (namespace\__loadI64($l4 + 40));
$l2 = (namespace\__loadI32($l4 + 36));
$l3 = (namespace\__loadI32($l4 + 32));
goto B6;
B53:
F2752::run(($l4 + 56) & 0xFFFFFFFF, $l1, $l2);
$l5 = (namespace\__loadI64($l4 + 72));
$l6 = (namespace\__loadI64($l4 + 64));
$l2 = (namespace\__loadI32($l4 + 60));
$l3 = (namespace\__loadI32($l4 + 56));
goto B6;
B50:
F2753::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 16));
$l2 = (namespace\__loadI32($l4 + 12));
$l3 = (namespace\__loadI32($l4 + 8));
goto B6;
B44:
if ((($l8 !== $l6))) { goto B93; }
F2754::run(($l4 + 80) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 96));
$l6 = (namespace\__loadI64($l4 + 88));
$l2 = (namespace\__loadI32($l4 + 84));
$l3 = (namespace\__loadI32($l4 + 80));
goto B6;
B93:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B107; }
F2755::run(($l4 + 104) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 120));
$l6 = (namespace\__loadI64($l4 + 112));
$l2 = (namespace\__loadI32($l4 + 108));
$l3 = (namespace\__loadI32($l4 + 104));
goto B6;
B107:
F2756::run(($l4 + 128) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = (namespace\__loadI64($l4 + 144));
$l6 = (namespace\__loadI64($l4 + 136));
$l2 = (namespace\__loadI32($l4 + 132));
$l3 = (namespace\__loadI32($l4 + 128));
B6:
namespace\__storeI32($l0, $l3);
namespace\__storeI32($l0 + 4, $l2);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
