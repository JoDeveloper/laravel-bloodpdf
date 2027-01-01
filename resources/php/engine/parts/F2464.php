<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2464 {
public static function run($l0) {
$l1 = 1;
if (((($l0 & 4294967292) === 2304))) { goto B1; }
if ((($l0 === 2381))) { goto B4; }
if ((((($l0 + 4294964934) & 0xFFFFFFFF) < 22))) { goto B1; }
B4:
$l1 = 0;
$l0 = ($l0 + 4294964911) & 0xFFFFFFFF;
if ((($l0 > 18))) { goto B1; }
$l1 = 393343 >> ($l0 & 31);
B1:
return $l1;
}
}
