<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2324 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B7; }
$t3 = namespace\__loadI32($l0);
if ((((namespace\__loadI328U((((($l5) ? $l0 : $t3) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) <= 225))) { goto B7; }
F119::run(($l3 + 48) & 0xFFFFFFFF, $l0, $l2);
$l5 = (namespace\__loadI32($l3 + 48));
$l4 = (namespace\__loadI64($l3 + 56));
if ((((($l1 + 4294839834) & 0xFFFFFFFF) > 25))) { goto B24; }
if ((((($l5 + 4294839834) & 0xFFFFFFFF) < 26))) { goto B6; }
B24:
if ((($l1 === 35))) { goto B31; }
if ((($l1 === 42))) { goto B31; }
if ((((($l1 + 4294967248) & 0xFFFFFFFF) < 10))) { goto B31; }
if ((((($l1 + 4294837504) & 0xFFFFFFFF) > 4294964479))) { goto B38; }
if ((((($l1 + 4294954240) & 0xFFFFFFFF) >= 4294962432))) { goto B38; }
if ((($l1 === 174))) { goto B38; }
if ((($l1 !== 169))) { goto B7; }
B38:
$l7 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = $l7;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B6; }
$l7 = (\is_int($v64 = $l4 - $l2) ? $v64 : namespace\__sub64($l4, $l2));
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B30; }
if ((((59 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B6; }
F119::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l4);
$l7 = (namespace\__loadI64($l3 + 24));
$l1 = (namespace\__loadI32($l3 + 16));
if ((((($l1 + 4294839301) & 0xFFFFFFFF) < 5))) { continue 1; }
if ((($l1 === 65039))) { continue 1; }
if ((($l1 !== 8205))) { goto B6; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B6; }
F119::run($l3, $l0, $l7);
$l7 = (namespace\__loadI64($l3 + 8));
$l1 = (namespace\__loadI32($l3));
if ((((($l1 + 4294837504) & 0xFFFFFFFF) > 4294964479))) { continue 1; }
if ((((($l1 + 4294956032) & 0xFFFFFFFF) < 4294964992))) { goto B6; }
continue 1;
}
B31:
$l4 = (($l5 === 65039)) ? $l4 : $l2;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B7; }
F119::run(($l3 + 32) & 0xFFFFFFFF, $l0, $l4);
$l4 = $l2;
if ((((namespace\__loadI32($l3 + 32)) !== 8419))) { goto B6; }
$l4 = (namespace\__loadI64($l3 + 40));
goto B6;
B30:
namespace\f45(534451064, 111);
namespace\__trap();
B7:
$l4 = $l2;
B6:
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l4;
}
}
