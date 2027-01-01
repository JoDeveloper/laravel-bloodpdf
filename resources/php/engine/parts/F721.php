<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F721 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l2 = (($l1 > 1048575)) ? 20 : ((($l1 > 65535)) ? 16 : 12);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = ($l1 >> ($l2 & 31)) & 15;
namespace\f99($l0, (($l3 < 10)) ? ($l3 | 48) : (($l3 + 55) & 0xFFFFFFFF));
if ((($l2 === 0))) { goto B4; }
$l3 = ($l2 + 4294967292) & 0xFFFFFFFF;
if ((($l3 > $l2))) { goto B3; }
$l2 = $l3;
continue 1;
}
B4:
return;
B3:
namespace\f45(1743309515, 44);
namespace\__trap();
}
}
