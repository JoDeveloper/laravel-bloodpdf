<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1792 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
namespace\f99($l0, 47);
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l1 = ($l3) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B13; }
$l3 = (namespace\__loadI328U($l1));
if (((((($l3 + 4294967263) & 0xFFFFFFFF) & 255) > 93))) { goto B20; }
$l4 = $l3 & 255;
if ((((($l4 + 4294967256) & 0xFFFFFFFF) < 2))) { goto B20; }
$t7 = ($l4 + 4294967236) & 0xFFFFFFFF;
if ($t7 === 0) { goto B20; } elseif ($t7 === 1) { goto B19; } elseif ($t7 === 2) { goto B20; } else { goto B28; }
B28:
$t8 = ($l4 + 4294967205) & 0xFFFFFFFF;
if ($t8 === 0) { goto B20; } elseif ($t8 === 1) { goto B19; } elseif ($t8 === 2) { goto B20; } else { goto B32; }
B32:
$t9 = ($l4 + 4294967173) & 0xFFFFFFFF;
if ($t9 === 0) { goto B20; } elseif ($t9 === 1) { goto B19; } elseif ($t9 === 2) { goto B20; } else { goto B36; }
B36:
if ((($l4 === 35))) { goto B20; }
if ((($l4 === 47))) { goto B20; }
if ((($l4 !== 37))) { goto B19; }
B20:
namespace\f99($l0, 35);
F1793::run($l0, $l3);
goto B18;
B19:
namespace\f99($l0, $l3);
B18:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B13:
}
}
