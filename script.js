$(document).ready(function () {
    try {
        console.log('script.js loaded: document ready');

    function loadTable() {
        console.log('loadTable: requesting attendance_rows.php');
        $.get("attendance_rows.php", function (data) {
            $("#attendanceBody").html(data);
            console.log('loadTable: data inserted, running updateTable');
            updateTable();
        }).fail(function (xhr, status, err) {
            console.error('Failed to load attendance_rows.php', status, err);
            alert('Failed to load attendance rows: ' + status);
        });
    }

    loadTable();

    function updateTable() {
        $("#attendanceTable tbody tr").each(function () {
            let sessions = $(this).find("td.session");
            let parts = $(this).find("td.participation");

            let abs = 0;
            sessions.each(function () {
                if ($(this).text().trim() !== "✓") abs++;
            });

            let par = 0;
            parts.each(function () {
                if ($(this).text().trim() === "✓") par++;
            });

            $(this).find(".abs").text(abs);
            $(this).find(".par").text(par);

            $(this).removeClass("green yellow red");

            if (abs < 3) $(this).addClass("green").find(".msg").text("Good attendance – Excellent participation");
            else if (abs <= 4) $(this).addClass("yellow").find(".msg").text("Warning – attendance low – Participate more");
            else $(this).addClass("red").find(".msg").text("Excluded – too many absences");
        });
    }

    console.log('Binding click handler for session/participation cells');
    $("#attendanceTable").on("click", "td.session, td.participation", function (e) {
        e.stopPropagation();
        let $cell = $(this);
        let oldVal = $cell.text().trim();
        let newVal = (oldVal === "✓") ? "" : "✓";
        // optimistic UI change
        $cell.text(newVal);
        updateTable();

        // persist change immediately
        let $row = $cell.closest('tr');
        let studentId = $row.data('id');

        let payload = {};
        if ($cell.hasClass('session')) {
            let sessionNum = $cell.data('session');
            let status = (newVal === '✓') ? 'present' : 'absent';
            let partCell = $row.find("td.participation[data-part='" + sessionNum + "']");
            let participationVal = (partCell.text().trim() === '✓') ? 1 : 0;

            payload = {
                student_id: studentId,
                session_id: sessionNum,
                status: status,
                participation: participationVal
            };

        } else if ($cell.hasClass('participation')) {
            let partNum = $cell.data('part');
            let participationVal = (newVal === '✓') ? 1 : 0;
            let sessionCell = $row.find("td.session[data-session='" + partNum + "']");
            let statusVal = (sessionCell.text().trim() === '✓') ? 'present' : 'absent';

            payload = {
                student_id: studentId,
                session_id: partNum,
                status: statusVal,
                participation: participationVal
            };
        }

        // send as form POST, expect JSON
        console.log('Sending payload to attendance_save.php', payload);
        $.ajax({
            url: 'attendance_save.php',
            method: 'POST',
            data: payload,
            dataType: 'json',
            timeout: 5000
        }).done(function (resp) {
            if (resp && resp.status === 'ok') {
                // saved successfully
                console.log('Saved', payload);
            } else {
                // server returned error JSON
                console.error('Save returned error', resp);
                // revert UI
                $cell.text(oldVal);
                updateTable();
                alert('Save failed: ' + (resp && resp.message ? resp.message : 'unknown error'));
            }
        }).fail(function (xhr, status, err) {
            console.error('Failed to save', 'status:', xhr.status, 'response:', xhr.responseText || status || err);
            // revert UI
            $cell.text(oldVal);
            updateTable();
            alert('Failed to save attendance — check server or network. See console for details.');
        });
    });

    console.log('Binding #saveAll click');
    $("#saveAll").click(function () {
        // Build requests per student/session because backend expects form POST per record
        let requests = [];

        $("#attendanceTable tbody tr").each(function () {
            let id = $(this).data("id");
            let sessions = {};
            let participation = {};

            $(this).find("td.session").each(function () {
                sessions[$(this).data("session")] = ($(this).text().trim() === "✓" ? "present" : "absent");
            });

            $(this).find("td.participation").each(function () {
                // participation should be 1 or 0
                participation[$(this).data("part")] = ($(this).text().trim() === "✓" ? 1 : 0);
            });

            // For each session number send a POST with both status and participation
            for (let s in sessions) {
                let sessNum = s;
                let status = sessions[s];
                let partVal = participation[sessNum] !== undefined ? participation[sessNum] : 0;

                // create a jQuery promise for this POST
                let req = $.post("attendance_save.php", {
                    student_id: id,
                    session_id: sessNum,
                    status: status,
                    participation: partVal
                });

                requests.push(req);
            }
        });

        // Wait for all requests to finish
        $.when.apply($, requests).done(function () {
            alert("Attendance Saved!");
            loadTable();
        }).fail(function () {
            alert("Error saving some attendance records. Check console.");
        });
    });

    // Show Report: summarize rows into reportSection
    console.log('Binding #showReport click');
    $("#showReport").click(function () {
        let html = '<h2 style="text-align:center">Attendance Report</h2>';
        html += '<div style="max-width:900px;margin:auto;">';
        html += '<table style="width:100%;border-collapse:collapse;">';
        html += '<thead><tr><th>Fullname</th><th>Absences</th><th>Participation</th><th>Message</th></tr></thead><tbody>';

        $("#attendanceTable tbody tr").each(function () {
            let name = $(this).find('td').first().text().trim();
            let abs = $(this).find('.abs').text().trim();
            let par = $(this).find('.par').text().trim();
            let msg = $(this).find('.msg').text().trim();

            html += '<tr>';
            html += '<td>' + name + '</td>';
            html += '<td>' + abs + '</td>';
            html += '<td>' + par + '</td>';
            html += '<td>' + msg + '</td>';
            html += '</tr>';
        });

        html += '</tbody></table></div>';
        $('#reportSection').html(html);
        // scroll to report
        $('html,body').animate({ scrollTop: $('#reportSection').offset().top - 20 }, 400);
    });

    // Sort by Absences (ascending)
    console.log('Binding #sortAbs, #sortPar, #highlightGood clicks');
    $("#sortAbs").click(function () {
        let rows = $("#attendanceTable tbody tr").get();
        rows.sort(function (a, b) {
            let aa = parseInt($(a).find('.abs').text()) || 0;
            let bb = parseInt($(b).find('.abs').text()) || 0;
            return aa - bb;
        });
        $.each(rows, function (idx, row) { $('#attendanceTable tbody').append(row); });
    });

    // Sort by Participation (descending)
    $("#sortPar").click(function () {
        let rows = $("#attendanceTable tbody tr").get();
        rows.sort(function (a, b) {
            let aa = parseInt($(a).find('.par').text()) || 0;
            let bb = parseInt($(b).find('.par').text()) || 0;
            return bb - aa;
        });
        $.each(rows, function (idx, row) { $('#attendanceTable tbody').append(row); });
    });

    // Highlight excellent students (those with green class)
    $("#highlightGood").click(function () {
        // toggle highlight on green rows
        $("#attendanceTable tbody tr").each(function () {
            if ($(this).hasClass('green')) {
                if ($(this).data('highlighted')) {
                    $(this).css('box-shadow', 'none').data('highlighted', false);
                } else {
                    $(this).css('box-shadow', '0 0 12px rgba(46, 204, 113, 0.45)').data('highlighted', true);
                }
            }
        });
    });

    } catch (ex) {
        console.error('Unhandled error in script.js:', ex);
        alert('A JavaScript error occurred: ' + ex.message);
    }
});
