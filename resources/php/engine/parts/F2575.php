<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2575 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
if ((($l1 === 0))) { goto B8; }
$l2 = 0;
$l3 = 0;
if ((((namespace\__loadI32(0 + 1297408)) !== 2))) { goto B7; }
$l4 = (namespace\__loadI64(0 + 1297416));
if (((((int)(($l4 === 0))) === 0))) { goto B16; }
$l2 = 0;
goto B8;
B16:
$l2 = 0;
$l3 = 0;
$l5 = ($l4 & 0xFFFFFFFF);
if ((((namespace\__loadI64((($l5 + 56) & 0xFFFFFFFF))) !== 5210476010630239282))) { goto B7; }
$l2 = 0;
$l3 = (namespace\__loadI64((($l5 + 16) & 0xFFFFFFFF)));
$l6 = (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF)));
$l1 = (F2576::run($l1, $l3, $l6));
if ((($l1 !== 0))) { goto B31; }
$l1 = (F2576::run(0, $l3, $l6));
B31:
$l6 = $l1 & 65535;
if ((($l6 === 0))) { goto B8; }
$l3 = 0;
if (((($l1 & 68719411200) === 0))) { goto B7; }
$l2 = 0;
$l3 = 0;
$t14 = namespace\__loadI64(0 + 1297424);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B7; }
$l3 = (($l1 >> 16) & 281474976710655);
$l2 = namespace\__add64(($l6 << (6 & 63)), $l4);
goto B7;
B8:
$l3 = 0;
B7:
namespace\__storeI64($l0, $l2);
namespace\__storeI64($l0 + 8, $l3);
}
}
