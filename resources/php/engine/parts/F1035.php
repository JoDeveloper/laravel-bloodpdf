<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1035 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if ((((($l0 + 4294967199) & 0xFFFFFFFF) < 26))) { goto B7; }
if ((((($l0 + 4294966224) & 0xFFFFFFFF) < 32))) { goto B7; }
if ((((int)(($l0 !== 247))) & ((int)(((($l0 + 4294967072) & 0xFFFFFFFF) < 31))))) { goto B7; }
if ((((($l0 + 4294966351) & 0xFFFFFFFF) >= 27))) { goto B14; }
$s0 = (($l0 === 962)) ? 931 : (($l0 + 4294967264) & 0xFFFFFFFF);
return $s0;
B14:
if ((((($l0 + 4294966355) & 0xFFFFFFFF) > 2))) { goto B20; }
$s0 = ($l0 + 4294967259) & 0xFFFFFFFF;
return $s0;
B20:
if ((((($l0 + 4294966323) & 0xFFFFFFFF) > 1))) { goto B26; }
$s0 = ($l0 + 4294967233) & 0xFFFFFFFF;
return $s0;
B26:
if (((($l0 & 4294967280) !== 1104))) { goto B32; }
$s0 = ($l0 + 4294967216) & 0xFFFFFFFF;
return $s0;
B32:
if ((($l0 > 65535))) { goto B38; }
$l1 = 1230576;
$l2 = -2;
$l3 = $l0 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((((19 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B38; }
$l4 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l5;
if ((((namespace\__loadI3216U($l4)) !== $l3))) { continue 1; }
break;
}
$l0 = (namespace\__loadI3216U((($l5 + 2) & 0xFFFFFFFF)));
B38:
$s0 = $l0;
return $s0;
B7:
return ($l0 + 4294967264) & 0xFFFFFFFF;
}
}
