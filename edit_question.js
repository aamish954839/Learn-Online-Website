    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editQuestionForm');

        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            const formData = new FormData(form);
            const xhr = new XMLHttpRequest();
            
            xhr.open('POST', './update_question.php', true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    alert('Question updated successfully!');
                    $('#editQuestionModal').modal('hide');
                    // Optionally, you can refresh the question list here
                } else {
                    alert('Error updating question.');
                }
            };
            
            xhr.send(formData);
        });
    });

    function populateModal(question) {
        document.getElementById('questionId').value = question.id;
        document.getElementById('questionText').value = question.text;
        document.getElementById('option1').value = question.options[0];
        document.getElementById('option2').value = question.options[1];
        document.getElementById('option3').value = question.options[2];
        document.getElementById('option4').value = question.options[3];
        document.getElementById('correctoption').value = question.correctoption;
    }
