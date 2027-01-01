<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1007 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l1 = ($l3) ? $l1 : $t2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B9; }
$l3 = (namespace\__loadI328U($l1));
$t5 = ($l3 + 4294967262) & 0xFFFFFFFF;
if ($t5 === 0) { goto B17; } elseif ($t5 === 1) { goto B15; } elseif ($t5 === 2) { goto B15; } elseif ($t5 === 3) { goto B15; } elseif ($t5 === 4) { goto B20; } elseif ($t5 === 5) { goto B16; } else { goto B21; }
B21:
$t6 = ($l3 + 4294967236) & 0xFFFFFFFF;
if ($t6 === 0) { goto B19; } elseif ($t6 === 1) { goto B15; } elseif ($t6 === 2) { goto B18; } else { goto B15; }
B20:
namespace\f98($l0, 1076084, 5);
goto B14;
B19:
namespace\f98($l0, 1071962, 4);
goto B14;
B18:
namespace\f98($l0, 1072201, 4);
goto B14;
B17:
namespace\f98($l0, 1071650, 6);
goto B14;
B16:
namespace\f98($l0, 1072806, 6);
goto B14;
B15:
if ((($l3 > 31))) { goto B45; }
if ((($l3 > 13))) { goto B14; }
if ((((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 9728) === 0))) { goto B14; }
B45:
namespace\f99($l0, $l3);
B14:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
B9:
}
}
