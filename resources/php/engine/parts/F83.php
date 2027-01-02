<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F83 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((((namespace\__loadI3216U($l1 + 104)) === 0))) { goto B11; }
$t2 = namespace\__loadI6432U($l1 + 100);
$t3 = F84::run($l2, $t2);
$t4 = namespace\__loadF64($l1 + 8);
$l6 = \unpack('q', \pack('e', ($t3 - $t4)))[1];
goto B10;
B11:
$l6 = (namespace\__loadI64($l1 + 40));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l6 === 0))) === 0))) { goto B26; }
$l4 = 0;
$l6 = 0;
goto B9;
B26:
$l8 = ((namespace\__loadI32($l1 + 32)) + $l7) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32((($l8 + 84) & 0xFFFFFFFF)));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B35; }
$l9 = ($l3 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((((namespace\__loadI328U($l9 + 3060)) & 6) === 2))) { goto B34; }
if (((namespace\__loadI328U($l9 + 3111)))) { goto B34; }
B35:
F83::run($l5, $l8, $l2, $l3, $l4);
if ((((namespace\__loadI64($l5)) === 1))) { goto B33; }
B34:
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l7 = ($l7 + 112) & 0xFFFFFFFF;
continue 1;
B33:
break;
}
$t16 = namespace\__loadF64($l8 + 8);
$t17 = namespace\__loadF64($l1 + 8);
$t18 = namespace\__loadI64($l5 + 8);
$l6 = \unpack('q', \pack('e', (($t16 - $t17) + (\unpack('e', \pack('q', $t18))[1]))))[1];
B10:
$l4 = 1;
B9:
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
