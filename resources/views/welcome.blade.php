<!DOCTYPE html>
<html lang="th">
<head>
     <link rel="stylesheet" href="{{ asset('assets/form-style.css') }}">
    <meta charset="UTF-8">
    <title>แบบฟอร์มข้อมูลส่วนตัว</title>
</head>
<body>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">

    <form action="#" method="post" enctype="multipart/form-data">
        <h1 style="text-align: center; margin-bottom: 20px;">Workshop CSS-JS</h1>
        <table>
            <tr>
                <td><label for="firstname">ชื่อ</label></td>
                <td><input type="text" id="firstname" name="firstname"></td>
            </tr>
            <tr>
                <td><label for="lastname">สกุล</label></td>
                <td><input type="text" id="lastname" name="lastname"></td>
            </tr>
            <tr>
                <td><label for="birthdate">วัน/เดือน/ปีเกิด</label></td>
                <td><input type="date" id="birthdate" name="birthdate"></td>
            </tr>
            <tr>
                <td><label for="age">อายุ</label></td>
                <td><input type="text" id="age" name="age"></td>
            </tr>
            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" id="male" name="gender" value="male">
                    <label for="male">ชาย</label>
                    <input type="radio" id="female" name="gender" value="female">
                    <label for="female">หญิง</label>
                </td>
            </tr>
            <tr>
                <td><label for="photo">รูป</label></td>
                <td><input type="file" id="photo" name="photo"></td>
            </tr>
            <tr>
                <td valign="middle"><label for="address">ที่อยู่</label></td>
                <td><textarea id="address" name="address" rows="5" cols="25"></textarea></td>
            </tr>
            <tr>
                <td><label for="color">สีที่ชอบ</label></td>
                <td>
                    <select id="color" name="color">
                        <option value="red">สีแดง</option>
                        <option value="blue">สีน้ำเงิน</option>
                        <option value="green">สีเขียว</option>
                        <option value="yellow">สีเหลือง</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" id="music1" name="music" value="phuea_chiwit">
                    <label for="music1">เพื่อชีวิต</label>
                    <input type="radio" id="music2" name="music" value="luk_thung">
                    <label for="music2">ลูกทุ่ง</label>
                    <input type="radio" id="music3" name="music" value="other">
                    <label for="music3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top: 15px; padding-bottom: 20px;">
                    <input type="checkbox" id="consent" name="consent">
                    <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                </td>
            </tr>
            <tr>
                <td><input type="reset" value="Reset"></td>
                <td align="center"><input type="submit" value="Submit"></td>
            </tr>
        </table>
    </form>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>

</body>
</html>


